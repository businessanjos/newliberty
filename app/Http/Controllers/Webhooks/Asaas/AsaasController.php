<?php

namespace App\Http\Controllers\Webhooks\Asaas;

use App\Enums\PaymentStatusEnum;
use App\Helpers\AsaasHelper;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Jobs\HandleAuthorizePayments;
use App\Models\Payment;
use App\Models\Plans;
use App\Models\Subscription;
use Illuminate\Support\Facades\Http;

class AsaasController extends Controller
{
    public function handle(Request $request)
    {
        $paymentStatus = $request->input('event');

        if ($request->input('payment.subscription')) {
            $subscription = Subscription::where('external_subscription_id', $request->input('payment.subscription'))->first();
        } else {
            $subscription = Subscription::find($request->input('payment.externalReference'));
        }

        if (!$subscription) {
            return;
        }

        switch ($paymentStatus) {
            case 'PAYMENT_AUTHORIZED':
                // Pagamento em cartão autorizado

                $subscription->payments()->updateOrCreate([
                    'external_payment_id' => $request->input('payment.id'),
                ], [
                    'amount' => $request->input('payment.value'),
                    'payment_method' => $request->input('payment.billingType'),
                    'external_payment_id' => $request->input('payment.id'),
                    'status' => PaymentStatusEnum::PROCESSING,
                ]);

                $asaasHelper = new AsaasHelper();
                if($request->input('payment.installmentNumber')) {
                    $trialEndsAt = $subscription->user->created_at->addDays(env('TRIAL_PERIOD_DAYS', 30));
                    $isTrialPeriod = $subscription && !$subscription->isExpired() ? false : now()->lessThanOrEqualTo($trialEndsAt);

                    if($request->input('payment.installmentNumber') == 1 && !$isTrialPeriod) {
                        if ($subscription->payment_method == 'two_cards') {
                            $payments = $subscription->payments()->where('installment', 1)->where('status', PaymentStatusEnum::PROCESSING)->count();

                            if($payments > 1) {
                                $asaasHelper->authorizePayments($subscription);
                            }
                        } else {
                            $asaasHelper->authorizePayments($subscription);
                        }
                    }
                }
                break;

            case 'PAYMENT_APPROVED_BY_RISK_ANALYSIS':
                // Aprovado pela análise manual de risco
                break;

            case 'PAYMENT_CREATED':
                // Geração de nova cobrança

                $subscription->payments()->updateOrCreate([
                    'external_payment_id' => $request->input('payment.id'),
                ], [
                    'amount' => $request->input('payment.value'),
                    'payment_method' => $request->input('payment.billingType'),
                    'external_payment_id' => $request->input('payment.id'),
                    'status' => PaymentStatusEnum::PENDING,
                    'installment' => $request->input('payment.installmentNumber'),
                ]);
                break;

            case 'PAYMENT_CONFIRMED':
                // Pagamento efetuado, saldo ainda não disponível


                $subscription->payments()->updateOrCreate([
                    'external_payment_id' => $request->input('payment.id'),
                ], [
                    'paid_at' => now(),
                    'status' => PaymentStatusEnum::PAID,
                    'amount' => $request->input('payment.value'),
                    'payment_method' => $request->input('payment.billingType'),
                    'paid_at' => now(),
                ]);

                /**
                 * Quando cair a fatura paga, irá verificar se foi paga nos dois cartões
                 * ao confirmar o pagamento em ambos, será adicionado um mês à assinatura.
                 */
                if ($subscription->payment_method == 'two_cards') {
                    $payments = $subscription->payments()->where('installment', $request->input('payment.installmentNumber'))
                        ->where('status', PaymentStatusEnum::PAID)->count();

                    if ($payments > 1) {
                        $endsAt = $subscription->ends_at > now() ? $subscription->ends_at : now();
                        $subscription->update([
                            'status' => 1,
                            'ends_at' => $endsAt->addMonth(),
                        ]);
                    }
                } else {
                    $endsAt = $subscription->ends_at > now() ? $subscription->ends_at : now();
                    $subscription->update([
                        'status' => 1,
                        'ends_at' => $endsAt->addMonth(),
                    ]);
                }


                if($request->input('payment.installmentNumber') == 12) {
                    /**
                     * Quando cair a última parcela da fatura, continuar o período de cobrança
                     * Obs.: só irá cair aqui, quando for uma FATURA, assinaturas não entrarão aqui
                     */
                    // $this->extendSubscription($subscription, $request);
                }

                break;

            case 'PAYMENT_ANTICIPATED':
                // Cobrança antecipada
                break;

            case 'PAYMENT_DELETED':
                // Cobrança removida
                break;

            case 'PAYMENT_REFUNDED':
                // Estorno total

                $subscription->update([
                    'status' => 0
                ]);

                break;

            case 'PAYMENT_REFUND_DENIED':
                // Estorno negado
                break;

            case 'PAYMENT_CHARGEBACK_REQUESTED':
                // Chargeback recebido
                break;

            case 'PAYMENT_AWAITING_CHARGEBACK_REVERSAL':
                // Aguardando repasse após disputa vencida
                break;

            case 'PAYMENT_DUNNING_REQUESTED':
                // Requisição de negativação
                break;

            case 'PAYMENT_CHECKOUT_VIEWED':
                // Fatura visualizada
                break;

            case 'PAYMENT_PARTIALLY_REFUNDED':
                // Estorno parcial
                break;

            case 'PAYMENT_SPLIT_DIVERGENCE_BLOCK':
                // Bloqueio por divergência de split
                break;

            case 'PAYMENT_AWAITING_RISK_ANALYSIS':
                // Aguardando análise manual de risco
                break;

            case 'PAYMENT_REPROVED_BY_RISK_ANALYSIS':
                // Reprovado na análise de risco
                break;

            case 'PAYMENT_UPDATED':
                // Alteração na cobrança
                break;

            case 'PAYMENT_RECEIVED':
                // Cobrança recebida

                $payment = Payment::where('external_payment_id', $request->input('payment.id'))->first();

                if($payment && $payment->status == PaymentStatusEnum::PENDING) {
                    $subscription->payments()->updateOrCreate([
                        'external_payment_id' => $request->input('payment.id'),
                    ], [
                        'paid_at' => now(),
                        'status' => PaymentStatusEnum::PAID,
                        'amount' => $request->input('payment.value'),
                        'payment_method' => $request->input('payment.billingType'),
                        'paid_at' => now(),
                    ]);

                    $endsAt = $subscription->ends_at > now() ? $subscription->ends_at : now();
                    $subscription->update([
                        'status' => 1,
                        'ends_at' => $endsAt->addMonth(),
                    ]);
                }

                break;

            case 'PAYMENT_OVERDUE':
                // Cobrança vencida
                break;

            case 'PAYMENT_RESTORED':
                // Cobrança restaurada
                break;

            case 'PAYMENT_REFUND_IN_PROGRESS':
                // Estorno em andamento
                break;

            case 'PAYMENT_RECEIVED_IN_CASH_UNDONE':
                // Recebimento em dinheiro desfeito
                break;

            case 'PAYMENT_CHARGEBACK_DISPUTE':
                // Disputa de chargeback
                break;

            case 'PAYMENT_DUNNING_RECEIVED':
                // Recebimento de negativação
                break;

            case 'PAYMENT_BANK_SLIP_VIEWED':
                // Boleto visualizado
                break;

            case 'PAYMENT_CREDIT_CARD_CAPTURE_REFUSED':
                // Captura recusada
                break;

            case 'PAYMENT_SPLIT_CANCELLED':
                // Split cancelado
                break;

            case 'PAYMENT_SPLIT_DIVERGENCE_BLOCK_FINISHED':
                // Bloqueio finalizado por divergência de split
                break;

            default:
                // Status desconhecido
                break;
        }
    }

    public function extendSubscription($subscription, $request)
    {
        $user = $subscription->user;
        $plan = Plans::where('period', 2)->first();

        $request = request()->merge([
            'billingType' => 'credit_card',
            'creditCardToken' => $request->input('payment.creditCard.creditCardToken'),
        ]);

        $asaasHelper = new AsaasHelper();
        $asaasHelper->payment($request->all(), $user, $plan, true);
    }
}
