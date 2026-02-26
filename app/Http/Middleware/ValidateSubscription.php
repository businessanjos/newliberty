<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ValidateSubscription
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if($user->hasRole('admin')){
            return $next($request);
        }

        if (!$user->hasRole('owner')) {
            $owner = $user->company->user;

            // Verifica se está no período de trial ou se tem uma subscription válida
            $isInTrialPeriod = $owner->created_at->addDays(env('TRIAL_PERIOD_DAYS') + 1) > now();
            $hasValidSubscription = $owner && !$owner->subscription->isExpired();

            if (!$isInTrialPeriod && !$hasValidSubscription) {
                return redirect()->route('dashboard')->with('error', 'Ops! Parece que sua conta está temporariamente bloqueada. Entre em contato com o administrador para resolver isso rapidinho! 😊');
            }

            return $next($request);
        }

        if ($user->created_at->addDays(env('TRIAL_PERIOD_DAYS') + 1) > now() || ($user->subscription && !$user->subscription->isExpired())) {
            return $next($request);
        }

        return redirect()->route('admin.accounts.index');
    }
}
