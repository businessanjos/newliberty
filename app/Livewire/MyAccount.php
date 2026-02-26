<?php

namespace App\Livewire;

use App\Helpers\AsaasHelper;
use App\Models\Plans;
use App\Models\User;
use App\Services\Evolution\SendMessageService;
use App\Services\OpenAI\ThreadService;
use Livewire\Component;
use Arr;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\On;
use Illuminate\Support\Facades\Log;
use Modules\Contacts\Models\Contact;
use Modules\Wpbox\Models\Message;

class MyAccount extends Component
{
    public Plans $currentPlan;
    public $step = 1, $company, $user, $paymentMethod, $externalSubscription, $pixQrCode,
        $cardNumber, $cardName, $cardCvc, $cardExpiry, $secondCardNumber, $secondCardName, $secondCardCvc, $secondCardExpiry,
        $flag = 'generic', $hasAddress, $addressZipCode, $addressStreet, $addressNumber, $addressComplement,
        $addressNeighborhood, $addressCity, $addressState, $document, $useTwoCards, $boleto;


    public function mount()
    {
        $this->user = auth()->user();
        $this->company = $this->user->company;
        $this->hasAddress = !(empty($this->company->user->zip_code) && empty($this->company->user->street) && empty($this->company->user->number) && empty($this->company->user->neighborhood) && empty($this->company->user->city) && empty($this->company->user->state));
    }

    public function render()
    {
        $plans = Plans::where(function($query) {
            if ($this->company->visible_plan_special == 1) {
                $query->whereIn('special', [0,1]);
            }
            else {
                $query->where('special', 0);
            }
            if ($this->company->currentPlan && $this->company->currentPlan->id != 1) {
                $query->where('id', '!=', 1);
            }

        })->get();

        return view('livewire.my-account', compact('plans'));
    }

    public function setPlan(Plans $plan)
    {
        $this->currentPlan = $plan;
        $this->step++;
        $user = auth()->user();
        $asaasHelper = new AsaasHelper();

        if($user->subscription && ($user->subscription->external_subscription_id && $user->subscription->external_subscription_id != 'yearly')) {
            $this->externalSubscription = $asaasHelper->getSubscription($user->subscription);
            $this->paymentMethod = 'current_card';
        }

        $this->dispatch("secondStep");
    }

    #[On('cancelSubscription')]
    public function cancelSubscription($data)
    {
        $user = auth()->user();
        $company = $user->company;

        if (!$company) {
            return;
        }

        $reasons = [
            1 => 'O valor não faz sentido para mim agora',
            2 => 'Não gerou resultados suficientes',
            3 => 'Dificuldade na configuração ou uso',
            4 => 'Vou utilizar outra ferramenta',
            5 => 'Estou encerrando ou pausando minha operação',
        ];

        if (isset($data['reason'])) {

            if ((int)$data['reason'] === 6 && !empty($data['other'])) {
                $company->cancel_reason = 'Outro: ' . trim($data['other']);
            } else {
                $company->cancel_reason = $reasons[(int)$data['reason']] ?? null;
            }

            $company->save();
        }

        $asaasHelper = new AsaasHelper();

        if (
            $user->subscription &&
            $user->subscription->external_subscription_id &&
            $user->subscription->external_subscription_id !== 'yearly'
        ) {
            $asaasHelper->deleteSubscription($user->subscription->id);
        } elseif ($user->subscription) {
            $asaasHelper->deletePayments($user->subscription->id);
        }

        Log::channel('plan-canceled')->info(
            'Cancelando assinatura: ' . $user->name .
            ' | Empresa: ' . $company->name .
            ' | Motivo: ' . $company->cancel_reason
        );

        $text = "Olá, a empresa {$company->name} acabou de cancelar a assinatura.\n"
            . "Motivo: {$company->cancel_reason}\n"
            . "Contato: {$company->user->phone}";

        $userSupport = User::where('phone', '43988698606')->first();

        $contact = Contact::where('phone', '5543988698606@s.whatsapp.net')
            ->where('company_id', 221)
            ->first();

        if ($contact) {

            $message = Message::create([
                "contact_id" => $contact->id,
                "company_id" => $contact->company_id,
                "value" => $text,
                "footer_text" => '',
                "buttons" => "[]",
                "is_message_by_contact" => false,
                "is_campign_messages" => false,
                "status" => 1,
                "message_type" => 2,
                "fb_message_id" => null,
                "step" => 2,
            ]);

            (new ThreadService)->addContactMsgToThread(
                $contact,
                $message->value,
                'assistant'
            );
        }

        if ($userSupport) {
            (new SendMessageService)->sendMessageToWhatsAppCompany(
                $text,
                $userSupport,
                'trial'
            );
        }

        $this->dispatch('subscriptionCanceledSuccessfully');
    }

    public function checkout()
    {
        $asaasHelper = new AsaasHelper();

        $this->validate([
            'paymentMethod' => 'required',
        ], [
            'paymentMethod.required' => __('O método de pagamento é obrigatório'),
        ]);

        if (!$this->hasAddress) {
            $this->validate([
                'addressZipCode' => 'required',
                'addressNumber' => 'required',
                'addressNeighborhood' => 'required',
                'addressCity' => 'required',
                'addressState' => 'required',
                'addressStreet' => 'required',
            ], [
                'addressZipCode.required' => __('O CEP é obrigatório'),
                'addressNumber.required' => __('O número é obrigatório'),
                'addressNeighborhood.required' => __('O bairro é obrigatório'),
                'addressCity.required' => __('A cidade é obrigatória'),
                'addressState.required' => __('O estado é obrigatório'),
                'addressStreet.required' => __('A rua é obrigatória'),
            ]);

            $this->user->update([
                'zip_code' => $this->addressZipCode,
                'address' => $this->addressStreet,
                'number' => $this->addressNumber,
                'district' => $this->addressNeighborhood,
                'city' => $this->addressCity,
                'state' => $this->addressState,
                'complement' => $this->addressComplement,
                'cnpj' => str_replace(['-', '.', '/'], '', $this->document),
            ]);
        }

        $expiryDate = explode('/', $this->cardExpiry);
        $user = auth()->user();

        // Monta a request padrão para a assinatura
        $request = request()->merge([
            'billingType' => $this->paymentMethod,
            'cycle' => $this->currentPlan->period == 1 ? 'MONTHLY' : 'YEARLY',
            'payment_method' => $this->useTwoCards ? 'two_cards' : $this->paymentMethod
        ]);

        // Se for cartão de crédito, adiciona os dados do respectivo
        if($this->paymentMethod == 'credit_card') {
            $request->merge([
                'creditCard' => [
                    'holderName' => $this->cardName,
                    'number' => str_replace(' ', '', $this->cardNumber),
                    'expiryMonth' => $expiryDate[0],
                    'expiryYear' => $expiryDate[1],
                    'ccv' => $this->cardCvc,
                ],
                "creditCardHolderInfo" => [
                    "name" => $user->name,
                    "email" => $user->email,
                    "cpfCnpj" => $user->document,
                    "postalCode" => $user->zip_code,
                    "addressNumber" => $user->number,
                    "phone" => $user->phone,
                ],
            ]);

            if($this->useTwoCards) {
                $secondExpiryDate = explode('/', $this->secondCardExpiry);
                $request->merge([
                    'secondCreditCard' => [
                        'holderName' => $this->secondCardName,
                        'number' => str_replace(' ', '', $this->secondCardNumber),
                        'expiryMonth' => $secondExpiryDate[0],
                        'expiryYear' => $secondExpiryDate[1],
                        'ccv' => $this->secondCardCvc,
                    ]
                ]);
            }
        }

        // Se utilizar outra forma de pagamento sem ser a atual, adiciona o billingType
        if($this->paymentMethod == 'current_card') {
            request()->merge([
                'billingType' => 'credit_card',
                'creditCardToken' => $this->externalSubscription['creditCard']['creditCardToken']
            ]);
        }

        if($user->subscription) {
            $user->subscription->update(['payment_method' => $this->useTwoCards ? 'two_cards' : $this->paymentMethod]);
        }

        if ($this->currentPlan->period != 1 && ($this->paymentMethod == 'credit_card' || $this->paymentMethod == 'current_card')) {
            $externalSubscription = $asaasHelper->payment($request->all(), $user, $this->currentPlan);
        } else {
            $externalSubscription = $asaasHelper->subscription($request->all(), $user, $this->currentPlan);
        }

        if ($externalSubscription['error']) {
            throw ValidationException::withMessages(Arr::pluck($externalSubscription['payload']['errors'], 'description'));
        }
        $this->externalSubscription = $externalSubscription['payload'];

        switch (true) {
            case $this->paymentMethod == 'pix':
                $this->pixQrCode = $asaasHelper->pixQrCode($this->externalSubscription['id']);
                break;
            case $this->paymentMethod == 'boleto':
                $this->boleto = $asaasHelper->billingInfo($this->externalSubscription['id']);
            default:
                break;
        }

        $this->step++;
    }

    #[On('setCardBrand')]
    public function setCardBrand($number)
    {
        $this->flag = get_card_brand($number);
    }

    #[On('getAddress')]
    public function getAddress()
    {
        $address = Http::get('https://viacep.com.br/ws/'. $this->addressZipCode .'/json/');
        $responseAddress = $address->json();

        if (!isset($responseAddress['erro'])) {
            $this->addressStreet = $responseAddress['logradouro'];
            $this->addressNeighborhood = $responseAddress['bairro'];
            $this->addressCity = $responseAddress['localidade'];
            $this->addressState = $responseAddress['uf'];
        } else {
            $this->addressZipCode = '';
        }
    }

    public function downloadBoleto($url)
    {
        $fileContent = file_get_contents($url);

        // Ensure the content is valid binary and not malformed UTF-8
        if ($fileContent === false) {
            abort(404, 'Arquivo não encontrado.');
        }

        // Laravel's response()->streamDownload is safer for binary files
        return response()->streamDownload(function () use ($fileContent) {
            echo $fileContent;
        }, 'boleto.pdf', [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="boleto.pdf"',
        ]);
    }
}
