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

class HandleAuthorizePayments implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $subscriptions = Subscription::whereHas('user', function ($query) {
            $query->whereDate('created_at', '>=', now()->subDays(env('TRIAL_PERIOD_DAYS') + 3))
                ->whereDate('created_at', '<=', now()->subDays(env('TRIAL_PERIOD_DAYS') - 3));
        })->get();

        $asaasHelper = new AsaasHelper();
        foreach ($subscriptions as $subscription) {
            if(!$subscription->isExpired()) {
                continue;
            }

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
}
