<?php

namespace App\Livewire\Companies;

use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Isolate;
use Livewire\Attributes\On;
use Livewire\Component;

#[Isolate]
class AvgFollowUpsUntilResponse extends Component
{
    public array $filters = [];
    public $avgFollowUps;
    public $tag_id = [ ];

    public function placeholder()
    {
        return view('placeholders.companies.avg-follow-ups-until-response');
    }

    #[On('updateFilters')]
    public function getInfos($filters)
    {
        $this->filters = $filters;
    }

    public function mount()
    {
        $this->filters = [];
    }

    public function render()
    {
        $companyId = session('company_id');
        $this->tag_id = $this->filters['tag_id'] ?? [];

        // 1. Construímos a query base
        $baseQuery = DB::table('messages as fu')
            ->join('contacts as c', 'c.id', '=', 'fu.contact_id')
            ->when(!empty($this->tag_id), function ($q) {
                $q->whereExists(function ($sub) {
                    $sub->selectRaw(1)
                        ->from('contacts_tags as ct')
                        ->whereColumn('ct.contact_id', 'c.id')
                        ->whereIn('ct.tag_id', $this->tag_id)
                        ->whereNull('ct.deleted_at');
                });
            })
            ->where('fu.company_id', $companyId)
            ->whereNotNull('fu.follow_up_id');

        // Filtros de Data limpos com 'match'
        $period = $this->filters['filterPeriod'] ?? 'today';
        match ($period) {
            'today'   => $baseQuery->whereDate('fu.created_at', now()->toDateString()),
            'week'    => $baseQuery->whereBetween('fu.created_at', [now()->startOfWeek(), now()->endOfWeek()]),
            'month'   => $baseQuery->whereBetween('fu.created_at', [now()->startOfMonth(), now()->endOfMonth()]),
            'quarter' => $baseQuery->whereBetween('fu.created_at', [now()->startOfQuarter(), now()->endOfQuarter()]),
            'year'    => $baseQuery->whereBetween('fu.created_at', [now()->startOfYear(), now()->endOfYear()]),
            default   => null,
        };

        // Adicionamos as colunas e a subquery de primeira resposta de forma nativa
        $baseQuery->select('fu.contact_id', 'fu.created_at as follow_up_created_at')
            ->selectSub(function ($query) {
                $query->selectRaw('MIN(r.created_at)')
                      ->from('messages as r')
                      ->whereColumn('r.contact_id', 'fu.contact_id')
                      ->whereColumn('r.created_at', '>', 'fu.created_at')
                      ->whereNull('r.follow_up_id'); 
            }, 'first_response_at');

        // 2. Calculamos a média usando fromSub 
        $avgFollowUps = DB::query()
            ->fromSub($baseQuery, 'sub')
            ->whereNotNull('sub.first_response_at')
            ->selectRaw('
                AVG(
                    (
                        SELECT COUNT(*)
                        FROM messages m
                        WHERE m.contact_id = sub.contact_id
                        AND m.created_at BETWEEN sub.follow_up_created_at AND sub.first_response_at
                        AND m.company_id = ?
                        AND m.follow_up_id IS NOT NULL
                    )
                ) as avg_follow_ups
            ', [$companyId])
            ->value('avg_follow_ups');

        $this->avgFollowUps = round((float) ($avgFollowUps ?? 0), 2);

        return view('livewire.companies.avg-follow-ups-until-response', [
            'avgFollowUps' => $this->avgFollowUps,
        ]);
    }
}
