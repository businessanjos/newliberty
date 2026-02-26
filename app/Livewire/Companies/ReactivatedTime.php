<?php

namespace App\Livewire\Companies;

use Carbon\CarbonInterval;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Isolate;
use Livewire\Attributes\On;
use Livewire\Component;

#[Isolate]
class ReactivatedTime extends Component
{
    public array $filters = [];
    public $timeReactivated;
    public $tag_id = [ ];

    public function placeholder()
    {
        return view('placeholders.companies.reactivated-time');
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

        // base query
        $query = DB::table(function ($query) use ($companyId) {
            $query->select(
                    'fu.contact_id',
                    'fu.created_at',
                    DB::raw('(
                        SELECT r.created_at
                        FROM messages as r
                        WHERE r.contact_id = fu.contact_id
                        AND r.created_at > fu.created_at
                        ORDER BY r.created_at ASC
                        LIMIT 1
                    ) as first_response_at')
                )
                ->from('messages as fu')
                ->where('fu.company_id', $companyId)
                ->whereNotNull('fu.follow_up_id')
                ->groupBy('fu.contact_id', 'fu.created_at');
        }, 'sub')
        ->join('contacts as c', 'c.id', '=', 'sub.contact_id')
        ->join('contacts_tags as ct', 'ct.contact_id', '=', 'c.id')
        ->when(!empty($this->tag_id), function ($q) {
                $q->whereIn('ct.tag_id', $this->tag_id);
            })
        ->whereNotNull('sub.first_response_at');
        
        // aplica filtro de período
        switch ($this->filters['filterPeriod'] ?? 'today') {
            case 'today':
                $query->whereDate('sub.created_at', date('Y-m-d'));
                break;

            case 'week':
                $query->whereBetween('sub.created_at', [
                    now()->subDays(7)->toDateString(),
                    now()->toDateString()
                ]);
                break;

            case 'month':
                $query->whereMonth('sub.created_at', date('m'))
                    ->whereYear('sub.created_at', date('Y'));
                break;

            case 'quarter':
                $query->whereBetween('sub.created_at', [
                    now()->subMonths(3)->toDateString(),
                    now()->toDateString()
                ]);
                break;

            case 'year':
                $query->whereYear('sub.created_at', date('Y'));
                break;

            default:
                break;
        }

        $avgseconds = $query->selectRaw('AVG(TIMESTAMPDIFF(SECOND, sub.created_at, sub.first_response_at)) as avg_seconds_until_reactivation')
            ->value('avg_seconds_until_reactivation');

        $timeReactivated = $avgseconds
            ? CarbonInterval::seconds($avgseconds)->cascade()->forHumans(['parts' => 2])
            : null;

        $this->timeReactivated = $timeReactivated;

        return view('livewire.companies.reactivated-time', [
            'timeReactivated' => $timeReactivated
        ]);
    }

}
