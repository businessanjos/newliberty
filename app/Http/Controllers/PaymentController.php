<?php

namespace App\Http\Controllers;

use App\Helpers\AsaasHelper;
use App\Models\Plans;
use App\Repositories\PaymentRepository;
use Illuminate\Http\Request;
use Arr;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\ValidationException;
use LVR\CreditCard\CardNumber;

class PaymentController extends AppBaseController
{
    /** @var PaymentRepository */
    private $paymentRepository;

    public function __construct(PaymentRepository $paymentRepo)
    {
        $this->paymentRepository = $paymentRepo;
    }

    public function index()
    {
        return view('accounts.index');
    }

    public function paymentInformations()
    {
        return view('accounts.payment-information');
    }

    public function storePaymentInformations(Request $request)
    {
        $expiryDate = explode('/', $request->cardExpiry);

        $request->validate([
            'cardNumber' => ['required'],
            'cardName' => 'required',
            'cardCvc' => 'required',
            'cardExpiry' => 'required',
            'postalCode' => 'required',
            'addressNumber' => 'required',
            'document' => 'required',
        ], [
            'cardNumber.required' => 'O cartão de crédito é obrigatório',
            'cardNumber.*' => 'Insira um cartão de crédito válido',
            'cardName.required' => 'O nome é obrigatório',
            'cardCvc.required' => 'O CVC é obrigatório',
            'cardExpiry.required' => 'A data de expiração é obrigatória',
            'postalCode.*' => 'O CEP é obrigatório',
            'addressNumber.*' => 'O número da casa é obrigatório',
            'phone.*' => 'O telefone é obrigatório',
            'document.required' => 'O documento é obrigatório',
            'document.unique' => 'Esse documento já está cadastrado'
        ]);

        $userPayload = [
            'document' => $request->input('document'),
            'zip_code' => $request->input('postalCode'),
            'number' => $request->input('addressNumber'),
        ];

        $address = Http::get('https://viacep.com.br/ws/' . $request->input('postalCode') . '/json/');
        $responseAddress = $address->json();

        if (!isset($responseAddress['erro'])) {
            $userPayload = array_merge($userPayload, [
                'address' => $responseAddress['logradouro'],
                'district' => $responseAddress['bairro'],
                'city' => $responseAddress['localidade'],
                'state' => $responseAddress['uf'],
            ]);
        }

        auth()->user()->update($userPayload);

        $asaasHelper = new AsaasHelper();
        $defaultPlan = Plans::first();

        $request->merge([
            'payment_method' => 'credit_card',
            'billingType' => 'CREDIT_CARD',
            'cycle' => 'MONTHLY',
            'description' => $defaultPlan->name,
            'creditCard' => [
                'holderName' => $request->cardName,
                'number' => str_replace(' ', '', $request->cardNumber),
                'expiryMonth' => $expiryDate[0],
                'expiryYear' => $expiryDate[1],
                'ccv' => $request->cardCvc,
                'email' => auth()->user()->email
            ],
            "creditCardHolderInfo" => [
                "name" => $request->cardName,
                "email" => auth()->user()->email,
                "cpfCnpj" => auth()->user()->document,
                "postalCode" => $request->postalCode,
                "addressNumber" => $request->addressNumber,
                "phone" => auth()->user()->phone,
            ],
        ]);

        $subscription = $asaasHelper->subscription($request->all(), auth()->user(), $defaultPlan);

        if ($subscription['error']) {
            throw ValidationException::withMessages(Arr::pluck($subscription['payload']['errors'], 'description'));
        }

        return redirect()->to('dashboard');
    }
}
