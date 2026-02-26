<?php

namespace App\Livewire\Companies;

use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Isolate;
use Livewire\Attributes\On;
use Livewire\Component;

#[Isolate]
class EfficiencyPeriodAfternoon extends Component
{
    public $conversionRate;
    public $tag_id = [];

    public function placeholder()
    {
        return view('placeholders.companies.efficiency-period-afternoon');
    }

    #[On('updateFilters')]
    public function getInfos($filters)
    {
        $companyId = session('company_id');
        $this->tag_id = $filters['tag_id'] ?? [];

        // base query com subselect
        $baseQuery = DB::table(DB::raw("(
            SELECT 
                fu.id,
                fu.created_at,
                fu.contact_id,
                (
                    SELECT r.id
                    FROM messages r
                    WHERE r.contact_id = fu.contact_id
                    AND r.created_at > fu.created_at
                    AND r.is_message_by_contact = 1
                    ORDER BY r.created_at
                    LIMIT 1
                ) AS first_response_id
            FROM messages fu
            WHERE fu.company_id = {$companyId}
            AND fu.follow_up_id IS NOT NULL
        ) as sub"))
        ->whereBetween(DB::raw('TIME(sub.created_at)'), ['12:00:00', '17:59:59']);

        if ($this->tag_id) {
            $baseQuery->join('contacts_tags as ct', 'ct.contact_id', '=', 'sub.contact_id')
                ->whereIn('ct.tag_id', $this->tag_id)
                ->whereNull('ct.deleted_at');
        }

        // aplica filtro de período
        switch ($filters['filterPeriod'] ?? 'today') {
            case 'today':
                $baseQuery->whereDate('sub.created_at', now()->toDateString());
                break;

            case 'week':
                $baseQuery->whereBetween('sub.created_at', [now()->startOfWeek(), now()->endOfWeek()]);
                break;

            case 'month':
                $baseQuery->whereBetween('sub.created_at', [now()->startOfMonth(), now()->endOfMonth()]);
                break;

            case 'quarter':
                $baseQuery->whereBetween('sub.created_at', [now()->startOfQuarter(), now()->endOfQuarter()]);
                break;

            case 'year':
                $baseQuery->whereYear('sub.created_at', now()->year);
                break;

            case 'custom':
                $baseQuery->whereBetween('sub.created_at', [
                    $filters['customStartDate'] ?? now()->startOfMonth(),
                    $filters['customEndDate'] ?? now()->endOfMonth(),
                ]);
                break;
        }

        // executa cálculo
        $afternoon = $baseQuery
            ->selectRaw('COUNT(*) as enviados, SUM(first_response_id IS NOT NULL) as respondidos')
            ->first();

        $this->conversionRate = $afternoon->enviados > 0
            ? ($afternoon->respondidos / $afternoon->enviados) * 100
            : 0;
    }

    public function mount()
    {
        $this->getInfos([]);
    }

    public function render()
    {
        return view('livewire.companies.efficiency-period-afternoon', [
            'conversionRate' => $this->conversionRate,
        ]);
    }
}
