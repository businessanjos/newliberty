<?php

namespace App\Livewire\Companies;

use App\Models\KanbanHistory;
use App\Models\KanbanTask;
use Livewire\Attributes\Isolate;
use Livewire\Attributes\On;
use Livewire\Component;

#[Isolate]
class FunnelConversationPipelineConfirmation extends Component
{
    public $totalConversion;
    public $totalConversionRate;
    public $contacts_passed;
    public $tag_id = [ ];

    public function placeholder()
    {
        return view('placeholders.companies.funnel-conversations-pipeline-confirmation');
    }

    #[On('updateFilters')]
    public function getInfos($filters)
    {
        $filters['filterPeriod'] = $filters['filterPeriod'] ?? 'today';
        if (isset($filters['tag_id'])) {
            $this->tag_id = $filters['tag_id'];
        }

        $companyId = session('company_id');
        $start = null;
        $end = null;

        // Define período de acordo com o filtro
        switch ($filters['filterPeriod'] ?? null) {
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

        $baseQuery = function ($listId) use ($companyId, $start, $end) {
            return KanbanTask::where('kanban_tasks.user_id', $companyId)
                ->where('list_id', $listId)
                ->when($this->tag_id, function ($query) {
                    $query->whereHas('contact.tags', function ($q) {
                        $q->whereIn('tags.id', $this->tag_id);
                    });
                })
                ->when($start && $end, function ($query) use ($start, $end) {
                    $query->whereBetween('kanban_tasks.updated_at', [$start, $end]);
                });
        };

        $confirmations = $baseQuery(4)->count(); // ok para o numero de confirmações;
        $this->totalConversion     = $confirmations;

        $queryRate = function ($listsId) use ($companyId, $start, $end) {
            return KanbanTask::where('kanban_tasks.user_id', $companyId)
                ->whereIn('list_id', $listsId)
                ->when($this->tag_id, function ($query) {
                    $query->whereHas('contact.tags', function ($q) {
                        $q->whereIn('tags.id', $this->tag_id);
                    });
                })
                ->when($start && $end, function ($query) use ($start, $end) {
                    $query->whereBetween('kanban_tasks.updated_at', [$start, $end]);
                });
        };

        $rateNumbers = $queryRate([3,4,5,6,7])->count();
        // $totalLeads = $leadsQuery()->count();
        $this->contacts_passed = KanbanHistory::where('company_id', session('company_id'))->where('previous_column_type', 'App\Models\KanbanList')->where('previous_column_id', 4)->count() ?? 0;

        $this->totalConversionRate = ($rateNumbers > 0 && $confirmations > 0)
            ? round(($confirmations / $rateNumbers) * 100, 0)
            : 0;
    }

    public function mount()
    {
        $this->getInfos([]);
    }

    public function render()
    {
        return view('livewire.companies.funnel-conversation-pipeline-confirmation');
    }
}
