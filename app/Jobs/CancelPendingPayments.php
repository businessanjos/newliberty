<?php

namespace App\Jobs;

use App\Enums\PaymentStatusEnum;
use App\Helpers\AsaasHelper;
use App\Models\Subscription;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class CancelPendingPayments implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $subscriptions = Subscription::where('payment_method', 'two_cards')->whereHas('payments', function ($query) {
            $query->where('status', '!=', PaymentStatusEnum::PAID)->where('installment', 1);
        })->get();

        $asaasHelper = new AsaasHelper();
        foreach ($subscriptions as $subscription) {
            foreach ($subscription->payments->where('installment', 1) as $payment) {
                $asaasInstallment = $asaasHelper->refundInstallments($payment);
            }
        }
    }
}
