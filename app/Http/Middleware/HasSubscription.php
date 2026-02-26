<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class HasSubscription
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        $subscription = $user->subscription ? $user->subscription->external_subscription_id : null;
        $trialEndsAt = $user->created_at->copy()->addDays(env('TRIAL_PERIOD_DAYS'));

        if($user && $user->hasRole('owner') && (!$subscription && $trialEndsAt > now())) {
            return redirect()->to(route('index.payment-informations'));
        }

        return $next($request);
    }
}
