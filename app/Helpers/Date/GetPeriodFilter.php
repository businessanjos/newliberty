<?php

namespace App\Helpers\Date;

use Carbon\Carbon;

class GetPeriodFilter
{
    // Função para pegar centralizar a captura do filtro da tela dash-mosaic e retornar valores padrão
    public static function getPeriodFilter($filters)
    {
        if(empty($filters)) {
            return [
                'start' => now()->startOfMonth(),
                'end' => now()->endOfMonth()
            ];
        }

        switch ($filters['filterPeriod']) {
            case 'today':
                $start = now()->startOfDay();
                $end   = now()->endOfDay();
                break;

            case 'week':
                $start = now()->startOfWeek();
                $end   = now()->endOfWeek();
                break;

            case 'month':
                $start = now()->startOfMonth();
                $end   = now()->endOfMonth();
                break;

            case 'quarter':
                $start = now()->startOfQuarter();
                $end   = now()->endOfQuarter();
                break;

            case 'year':
                $start = now()->startOfYear();
                $end   = now()->endOfYear();
                break;

            case 'custom':
                $start = $filters['customStartDate'] ?? null;
                $end   = $filters['customEndDate'] ?? null;
                break;

            default:
                break;
        }

        return [
            'start' => $start,
            'end' => $end
        ];
    }
}
