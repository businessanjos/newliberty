<?php

namespace App\Services\Plan;

use App\Models\Plans;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PlanLimitService
{
    public static function getUsage(string $type): array
    {
        $user = Auth::user();

        // Admin = ilimitado
        if (!$user || $user->hasRole('admin')) {
            return self::unlimited();
        }

        // Recupera Plano e Empresa corretamente
        if ($user->hasRole('owner')) {
            $plan = Plans::find($user->mplanid());
            $company = $user->company;
        } else {
            $owner = $user->company->user ?? null;
            $plan = $owner ? Plans::find($owner->mplanid()) : null;
            $company = $user->company;
        }

        if (!$plan || !$company) {
            return self::empty();
        }
        
        if ($company->id == 28) {
            $label = ($type === 'contacts') ? 'Contatos' : '';
            return self::unlimited($label);
        }

        $used = 0;
        $label = '';
        $startOfMonth = Carbon::now()->startOfMonth();

        switch ($type) {
            case 'contacts':
                $limit = intval($plan->limit_orders);

                $used = DB::table('contacts')
                    ->where('created_at', '>=', $startOfMonth) 
                    ->where('company_id', $company->id)
                    ->count();

                $label = 'Contatos';
                break;

            default:
                return self::empty();
        }

        // Limite ilimitado (caso o plano no banco seja 0 ou negativo)
        if ($limit <= 0) {
            return self::unlimited($label);
        }

        // Cálculos normais
        $percentage = min(100, ($used / $limit) * 100);
        $remaining = max(0, $limit - $used);

        // Status visual
        if ($percentage >= 100) {
            $status = 'danger';
        } elseif ($percentage >= 80) {
            $status = 'warning';
        } else {
            $status = 'success';
        }

        return [
            'label' => $label,
            'limit' => $limit,
            'used' => $used,
            'remaining' => $remaining,
            'percentage' => round($percentage),
            'status' => $status,
            'can_create' => $used < $limit,
            'message' => "{$used} de {$limit} {$label} utilizadas este mês"
        ];
    }

    public static function canCreate(string $type): bool
    {
        return self::getUsage($type)['can_create'];
    }

    private static function unlimited($label = '')
    {
        return [
            'label' => $label,
            'limit' => null,
            'used' => 0,
            'remaining' => null,
            'percentage' => 0,
            'status' => 'success',
            'can_create' => true,
            'message' => 'Ilimitado'
        ];
    }

    private static function empty()
    {
        return [
            'label' => '',
            'limit' => 0,
            'used' => 0,
            'remaining' => 0,
            'percentage' => 0,
            'status' => 'danger',
            'can_create' => false,
            'message' => 'Plano não encontrado'
        ];
    }
}