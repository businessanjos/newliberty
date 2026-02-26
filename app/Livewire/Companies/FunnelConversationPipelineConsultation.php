<?php

namespace App\Livewire\Companies;

use App\Models\Company;
use App\Models\KanbanHistory;
use App\Models\KanbanTask;
use Livewire\Attributes\Isolate;
use Livewire\Attributes\On;
use Livewire\Component;

#[Isolate]
class FunnelConversationPipelineConsultation extends Component
{
    public $totalConversion;
    public $totalConversionRate;
    public $contacts_passed;
    public $tag_id = [ ];
    public $nameCard;

    public function placeholder()
    {
        return view('placeholders.companies.conversations-pipeline-consultation');
    }

    #[On('updateFilters')]
    public function getInfos($filters) {
        $filters['filterPeriod'] = $filters['filterPeriod'] ?? 'today';
        $companyId = session('company_id');
        if (isset($filters['tag_id'])) {
            $this->tag_id = $filters['tag_id'];
        }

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

        $consultations   = $baseQuery(5)->count();

        $this->totalConversion = $consultations;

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
        $this->contacts_passed = KanbanHistory::where('company_id', session('company_id'))->where('previous_column_type', 'App\Models\KanbanList')->where('previous_column_id', 5)->count() ?? 0;

        $this->totalConversionRate = ($rateNumbers > 0 && $consultations > 0)
            ? round(($consultations / $rateNumbers) * 100, 0)
            : 0;

    }

    public function mount()
    {
        $this->getInfos([]);
    }

    public function render()
    {
        $this->nameCard = Company::with('niche')
            ->where('id', session('company_id'))
            ->first()
            ->niche
            ->name;

            return view('livewire.companies.funnel-conversation-pipeline-consultation',
                [
                    'nameCard' => $this->nameCard
                ]
        );
    }
}
