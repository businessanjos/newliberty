<?php

namespace App\Livewire\Companies;

use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Isolate;
use Livewire\Attributes\On;
use Livewire\Component;

#[Isolate]
class ScheduledFollowUp extends Component
{
    public $totalFollowUp;
    public $scheduledFollowUp;
    public $tag_id = [ ];
    
    /**
     * Loads the leads follow-up placeholder view.
     *
     * @return \Illuminate\View\View
     */

    public function placeholder()
    {
        return view('placeholders.companies.scheduled-follow-up');
    }

    #[On('updateFilters')]
    public function getInfos($filters)
    {
        $filters['filterPeriod'] = $filters['filterPeriod'] ?? 'today';
        $companyId = session('company_id');
        $this->tag_id = $filters['tag_id'] ?? [];

        $total = DB::table('follow_up_rules as fr')
        ->join('follow_up_messages as fm', 'fm.follow_up_rule_id', '=', 'fr.id')
        ->join('contacts as c', 'c.company_id', '=', 'fr.company_id')
        ->leftJoin('messages as m', function ($join) {
            $join->on('m.media_id', '=', 'fm.id')
                ->on('c.id', '=', 'm.contact_id');
        })
        ->where('fr.company_id', $companyId)
        ->whereNull('c.deleted_at')
        ->where('c.active_followup', 1)
        ->where('resolved_chat', 0)
        ->whereNull('c.user_id')
        ->when($this->tag_id, function ($q) {
            $q->whereExists(function ($sub) {
                $sub->select(DB::raw(1))
                    ->from('contacts_tags as ct')
                    ->whereColumn('ct.contact_id', 'c.id')
                    ->whereIn('ct.tag_id', $this->tag_id)
                    ->whereNull('ct.deleted_at');
            });
        })
        ->when($filters['filterPeriod'] ?? null, function ($q, $period) {
            switch ($period) {
                case 'today':
                    $q->whereDate('fr.created_at', date('Y-m-d'));
                    break;
                case 'week':
                    $q->whereBetween('fr.created_at', [now()->startOfWeek(), now()->endOfWeek()]);
                    break;
                case 'month':
                    $q->whereBetween('fr.created_at', [now()->startOfMonth(), now()->endOfMonth()]);
                    break;
                case 'quarter':
                    $q->whereBetween('fr.created_at', [now()->startOfQuarter(), now()->endOfQuarter()]);
                    break;
                case 'year':
                    $q->whereBetween('fr.created_at', [now()->startOfYear(), now()->endOfYear()]);
                    break;
            }
        })
        ->count();

        $this->totalFollowUp = $total; 
    }

    public function mount()
    {
        $this->getInfos([]);
    }

    public function render()
    {
        return view('livewire.companies.scheduled-follow-up', [
            'totalFollowUp' => $this->totalFollowUp,
        ]);
    }
}
