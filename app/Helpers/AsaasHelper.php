<?php

namespace App\Helpers;

use App\Models\Company;
use App\Models\Plans;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Http;
use Str;
use Log;

class AsaasHelper
{
    private $client;

    public function __construct()
    {
        $this->client = Http::withHeaders(['access_token' => env('ASAAS_API_KEY')]);
    }

    /**
     * Encontra ou cria o usuário dentro da plataforma do asaas
     *
     * @param User $user
     * @return mixed|void
     */
    public function customer(User $user)
    {
        // Se o usuário já está registrado, retorna o cliente
        if ($user->external_customer_id) {
            $customer = $this->client->get(env('ASAAS_API_URL') . 'customers/' . $user->external_customer_id)->json();

            return $customer;
        }

        // Verifica se o usuário já está registrado
        $customer = $this->client->get(env('ASAAS_API_URL') . 'customers', [
            'cpfCnpj' => str_replace(['.', '-', '/'], '', $user->document)
        ])->json();

        // Se não retornar usuário com aquele documento, cria um novo
        if ($customer['totalCount'] == 0) {
            // Faz a chamada do endpoint de criacão de usuários
            $customer = $this->client->post(env('ASAAS_API_URL') . 'customers', [
                'name' => $user->name,
                'cpfCnpj' => str_replace(['.', '-'], '', $user->document),
                'email' => $user->email,
                'notificationDisabled' => true
            ])->json();

            // Cadastra o id do asaas ao usuário, se não retorna o erro que foi dado
            if (!isset($customer['errors'])) {
                $user->update(
                    [
                        'external_customer_id' => $customer['id'],
                        'created_at' => now() // atualizar data do cadastro, para começar a contar o tempo de uso do trial, apos cadastro no asaas
                    ]
                );
            }
        } else {
            $customer = $customer['data'][0];
        }

        // Retorna os dados do usuário
        return $customer;
    }

    /**
     * Edita o usuário dentro da plataforma do asaas
     *
     * @param User $user
     */
    public function updateCustomer(User $user)
    {
        try {
            // Atualiza os dados do usuário
            $payload = [
                'mobilePhone' => $user->phone,
                'address' => $user->address,
                'postalCode' => $user->zip_code,
                'addressNumber' => $user->number,
                'complement' => $user->complement,
                'province' => $user->district,
                'cpfCnpj' => $user->document,
                'stateInscription' => $user->ie,
            ];

           $this->client->put(env('ASAAS_API_URL') . 'customers/' . $user->external_customer_id, $payload)->json();
        } catch (\Throwable $th) {
            Log::warning("Erro ao atualizar o usuário na plataforma do asaas: " . $th->getMessage());
        }
    }

    public function subscription($data, User $user, Plans $plan)
    {
        $customer = $this->customer($user);

        if (isset($customer['errors'])) {
            return [
                'payload' => $customer,
                'error' => true
            ];
        }

        $trialEndsAt = $user->created_at->copy()->addDays(env('TRIAL_PERIOD_DAYS'));

        switch (true) {
            case now()->lessThan($trialEndsAt):
                $nextDueDate = $trialEndsAt;
                break;
            case $user->subscription && !$user->subscription->isExpired():
                $nextDueDate = $user->subscription->ends_at;
                break;
            default:
                $nextDueDate = now();
                break;
        }
        
        if ($user->company->referral_id && $user->company->referral_id != 28) {
            $plan = Plans::where('name', 'Basic Mensal')->first();

            $oneOffPayload = [
                'customer' => $customer['id'],
                'billingType' => isset($data['billingType']) ? Str::upper($data['billingType']) : 'UNDEFINED',
                'value' => $plan->price / 2, 
                'dueDate' => now()->format('Y-m-d'), 
                'description' => "Liberty IA - Basic Mensal (1º mês com 50% OFF)",
                'remoteIp' => request()->ip(),
            ];

            if(isset($data['creditCard'])) $oneOffPayload['creditCard'] = $data['creditCard'];
            if(isset($data['creditCardHolderInfo'])) $oneOffPayload['creditCardHolderInfo'] = $data['creditCardHolderInfo'];
            if(isset($data['creditCardToken'])) $oneOffPayload['creditCardToken'] = $data['creditCardToken'];

            // CORREÇÃO: Adicionando o split na cobrança avulsa
            $oneOffPayload['split'][] = [
                'walletId' => $user->company->currentReferral->external_wallet_id,
                'percentualValue' => env('REFERRAL_TIER_I'),
                'description' => sprintf('Comissão referente ao 1º mês (50%% OFF) do Liberty para %s', $user->company->name)
            ];

            // Envia a cobrança avulsa para o endpoint de pagamentos
            $this->client->post(env('ASAAS_API_URL') . 'payments', $oneOffPayload)->json();

            $nextDueDate = now()->addMonth();
        }

        $payload = [
            'description' => $plan->period == 1 ? "Liberty IA - Mensal" : "Liberty IA - Anual",
            'customer' => $customer['id'],
            'value' => $plan->price, 
            'nextDueDate' => $nextDueDate, 
            'cycle' => $data['cycle'],
            'remoteIp' => request()->ip()
        ];

        if(isset($data['billingType'])) {
            $payload['billingType'] = Str::upper($data['billingType']);
        }

        if(isset($data['creditCard'])) {
            $payload['creditCard'] = $data['creditCard'];
        }

        if(isset($data['creditCardHolderInfo'])) {
            $payload['creditCardHolderInfo'] = $data['creditCardHolderInfo'];
        }

        if(isset($data['creditCardToken'])) {
            $payload['creditCardToken'] = $data['creditCardToken'];
        }

        // Gerar o split de pagamento para o referral
        if($user->company->referral_id) {
            $payload['split'][] = [
                'walletId' => $user->company->currentReferral->external_wallet_id,
                'percentualValue' => env('REFERRAL_TIER_I'),
                'description' => sprintf('Comissão referente à assinatura do Liberty para %s', $user->company->name)
            ];
        }

        if (!$user->subscription->external_subscription_id || $user->subscription->subscriptionPlan->id != $plan->id) {
            if($user->subscription->external_subscription_id) {
                $this->deleteSubscription($user->subscription->id);
            }

            $subscription = $this->client->post(env('ASAAS_API_URL') . 'subscriptions', $payload)->json();
        } else {
            // Para atualizar as propriedades possíveis de cobranças pendentes já existentes, ex: valor, forma de pagamento, etc...
            $payload['updatePendingPayments'] = true;
            unset($payload['nextDueDate'], $payload['description'], $payload['cycle']);

            $subscription = $this->client->put(env('ASAAS_API_URL') . 'subscriptions/' . $user->subscription->external_subscription_id, $payload)->json();
        }

        if (isset($subscription['errors'])) {
            return [
                'payload' => $subscription,
                'error' => true
            ];
        }

        $user->subscription->updateOrCreate([
            'user_id' => $user->id,
        ],[
            'external_subscription_id' => $subscription['id'],
            'plan_amount' => $plan->value,
            'subscription_plan_id' => $plan->id,
            'plan_frequency' => $plan->period,
            'starts_at' => now(),
            'payment_method' => $data['payment_method'] ?? $data['paymentMethod'] ?? null,
        ]);

        $this->subscriptionInvoiceSettings($subscription['id']);

        return [
            'payload' => $subscription,
            'error' => false
        ];
    }

    public function deleteSubscription($id)
    {
        $subscription = Subscription::find($id);
        $assinatura = $this->client->delete(env('ASAAS_API_URL') . 'subscriptions/' . $subscription->external_subscription_id)->json();
        if (isset($assinatura['errors'])) {
            $filteredErrors['errors'] = Arr::pluck($assinatura['errors'], 'description');
            return response($filteredErrors, 422);
        }

        $subscription->update([
            'external_subscription_id' => null
        ]);

        return;
    }

    public function deletePayments($id)
    {
        $subscription = Subscription::find($id);

        foreach ($subscription->payments->where("status", "pending") as $payment) {
            $payment->update(['status' => 'canceled']);

            $pagamento = $this->client->delete(env('ASAAS_API_URL') . 'payments/' . $payment->external_payment_id)->json();
            if (isset($pagamento['errors'])) {
                $filteredErrors['errors'] = Arr::pluck($pagamento['errors'], 'description');
                return response($filteredErrors, 422);
            }

        }

        $subscription->update([
            'external_subscription_id' => null
        ]);

        return;
    }

    public function updateSubscription($subscription)
    {
        $assinatura = $this->client->put(env('ASAAS_API_URL') . 'subscriptions/' . $subscription->external_subscription_id, [
            'value' => $subscription->plan_amount
        ])->json();

        if (isset($assinatura['errors'])) {
            $filteredErrors['errors'] = Arr::pluck($assinatura['errors'], 'description');
            return response($filteredErrors, 422);
        }

        return;
    }

    public function getSubscription($subscription)
    {
        $assinatura = $this->client->get(env('ASAAS_API_URL') . 'subscriptions/' . $subscription->external_subscription_id)->json();

        return $assinatura;
    }

    public function subscriptionPayments($externalSubscriptionId)
    {
        $subscriptionPayments = $this->client->get(env('ASAAS_API_URL') . 'subscriptions/' . $externalSubscriptionId . '/payments', [
            'status' => 'PENDING'
        ])->json();

        return $subscriptionPayments;
    }

    public function payment($data, User $user, Plans $plan, $renew = false)
    {
        $customer = $this->customer($user);

        if(isset($data['creditCard'])) {
            $cards[] = $data['creditCard'];

            if(isset($data['secondCreditCard'])) {
                $cards[] = $data['secondCreditCard'];
            }
        }

        if (isset($customer['errors'])) {
            return [
                'payload' => $customer,
                'error' => true
            ];
        }

        $trialEndsAt = $user->created_at->copy()->addDays(env('TRIAL_PERIOD_DAYS'));

        switch (true) {
            case now()->lessThan($trialEndsAt):
                $nextDueDate = $trialEndsAt;
                break;
            case $user->subscription && !$user->subscription->isExpired():
                $nextDueDate = $user->subscription->ends_at;
                break;
            default:
                $nextDueDate = now();
                break;
        }

        $planPrice = isset($cards) ? $plan->price / count($cards) : $plan->price;
        $payload = [
            'description' => $plan->period == 1 ? "Liberty IA - Mensal" : "Liberty IA - Anual",
            'customer' => $customer['id'],
            'value' => $planPrice,
            'dueDate' => $nextDueDate,
            'externalReference' => $user->subscription->id,
            'remoteIp' => request()->ip(),
        ];

        if(isset($data['billingType'])) {
            $payload['billingType'] = Str::upper($data['billingType']);

            if($data['billingType'] === 'credit_card') {
                $payload['installmentCount'] = 12;
                $payload['totalValue'] = $planPrice;
            }
        }
        // Gerar o split de pagamento para o referral
        if($user->company->referral_id) {
            $payload['split'][] = [
                'walletId' => $user->company->currentReferral->external_wallet_id,
                'percentualValue' => env('REFERRAL_TIER_I'),
                'description' => sprintf('Comissão referente à assinatura do Liberty para %s', $user->company->name)
            ];
        }

        if (isset($data['creditCard']) || isset($data['creditCardToken'])) {
            if(isset($data['creditCardHolderInfo'])) {
                $payload['creditCardHolderInfo'] = $data['creditCardHolderInfo'];
            }

            if (isset($data['creditCardToken'])) {
                // Cria pagamento para quando usar cartão de crédito tokenizado
                $payload['creditCardToken'] = $data['creditCardToken'];

                $payment = $this->sendPaymentToAsaas($renew, $user, $plan, $data, $payload);

                if (isset($payment['errors'])) {
                    return [
                        'payload' => $payment,
                        'error' => true
                    ];
                }
            } else {
                // Cria pagamento para quando adicionar cartão de crédito
                foreach ($cards as $card) {
                    if(isset($data['creditCard'])) {
                        $payload['creditCard'] = $card;
                    }

                    $payment = $this->sendPaymentToAsaas($renew, $user, $plan, $data, $payload);

                    if (isset($payment['errors'])) {
                        return [
                            'payload' => $payment,
                            'error' => true
                        ];
                    }
                }
            }

        } else {
            // Cria pagamento para outras formas de pagamento
            $payment = $this->sendPaymentToAsaas($renew, $user, $plan, $data, $payload);

            if (isset($payment['errors'])) {
                return [
                    'payload' => $payment,
                    'error' => true
                ];
            }
        }

        $user->subscription->updateOrCreate([
            'user_id' => $user->id,
        ],[
            'plan_amount' => $plan->value,
            'subscription_plan_id' => $plan->id,
            'plan_frequency' => $plan->period,
            'starts_at' => now(),
            'external_subscription_id' => 'yearly',
            'payment_method' => $data['payment_method'] ?? $data['paymentMethod'] ?? null,
        ]);

        return [
            'payload' => $payment,
            'error' => false
        ];
    }

    private function sendPaymentToAsaas($renew, $user, $plan, $data, $payload) {
        if(!$renew) {
            if (!$user->subscription->external_subscription_id || $user->subscription->subscriptionPlan->id != $plan->id) {
                if($user->subscription->external_subscription_id) {
                    $this->deleteSubscription($user->subscription->id);
                }

                if(isset($data['creditCard']) || isset($data['creditCardToken'])) {
                    $payload['authorizeOnly'] = true;
                }
                $payment = $this->client->post(env('ASAAS_API_URL') . 'payments', $payload)->json();
            } else {
                // Para atualizar as propriedades possíveis de cobranças pendentes já existentes, ex: valor, forma de pagamento, etc...
                $payload['updatePendingPayments'] = true;
                unset($payload['nextDueDate'], $payload['description'], $payload['cycle']);

                $payment = $this->client->put(env('ASAAS_API_URL') . 'payments/' . $user->subscription->external_subscription_id, $payload)->json();
            }
        } else {
            if(isset($data['creditCard']) || isset($data['creditCardToken'])) {
                $payload['authorizeOnly'] = true;
            }
            $payment = $this->client->post(env('ASAAS_API_URL') . 'payments', $payload)->json();
        }

        return $payment;
    }

    public function subscriptionInvoiceSettings($externalSubscriptionId)
    {
        $this->client->post(env('ASAAS_API_URL') . 'subscriptions/' . $externalSubscriptionId . '/invoiceSettings', [
            "municipalServiceId" => "77519",
            "municipalServiceName" => "1.05 | 010501219 - LICENCIAMENTO OU CESSÃO DE USO DE PROGRAMAS DE COMPUTAÇÃO.",
            "taxes" => [
                "retainIss" => false,
                "iss" => 2.00,
                "cofins" => 0,
                "csll" => 0,
                "inss" => 0,
                "ir" => 0,
                "pis" => 0
            ],
            "effectiveDatePeriod" => "ON_PAYMENT_CONFIRMATION",
            "observations" => "Nota fiscal referente à assinatura do Liberty."
        ])->json();
    }

    public function pixQrCode($externalSubscriptionId)
    {
        $payments = $this->subscriptionPayments($externalSubscriptionId);
        if (count($payments['data']) == 0) {
            return;
        }
        $payment = $payments['data'][0];

        $pixCode = $this->client->get(env('ASAAS_API_URL') . 'payments/' . $payment['id'] . '/pixQrCode')->json();

        return $pixCode;
    }

    public function billingInfo($externalSubscriptionId)
    {
        $payments = $this->subscriptionPayments($externalSubscriptionId);
        if (count($payments['data']) == 0) {
            return;
        }
        $payment = $payments['data'][0];

        $billingInfo = $this->client->get(env('ASAAS_API_URL') . 'payments/' . $payment['id'] . '/billingInfo')->json();

        return $billingInfo;
    }

    public function createWallet(Company $company)
    {
        $payload = [
            'name'=> $company->name,
            'email'=> $company->external_email,
            'cpfCnpj'=> $company->external_document,
            'mobilePhone'=> $company->user->phone,
            'incomeValue'=> 50000,
            'address'=> $company->user->address,
            'addressNumber'=> $company->user->number,
            'province'=> $company->user->district,
            'postalCode'=> $company->user->zip_code,
        ];

        if(strlen($company->external_document) == 14) {
            $payload['companyType'] = "INDIVIDUAL";
        } else {
            $payload['birthDate'] = "2000-01-01";
        }

        $response = $this->client->post(env('ASAAS_API_URL') . 'accounts', $payload)->json();

        if(isset($response['errors'])) {
            Log::info('Erro ao criar conta na asaas');
            Log::warning($response);
            return $response;
        }

        $company->update([
            'external_wallet_id' => $response['walletId']
        ]);

        return $response;
    }

    public function authorizePayments($subscription)
    {
        $payments = $subscription->payments()->where('installment', 1)->get();

        foreach ($payments as $payment) {
            Http::withHeaders(['access_token' => env('ASAAS_API_KEY')])->post(env('ASAAS_API_URL') . "payments/{$payment->external_payment_id}/captureAuthorizedPayment");
        }
    }
}
