<?php

namespace App\Livewire\Companies;

use App\Models\Company;
use App\Models\KanbanTask;
use Livewire\Attributes\Isolate;
use Livewire\Attributes\On;
use Livewire\Component;

#[Isolate]
class ConversationPipelineConsultation extends Component
{
    public $totalConversion;
    public $totalConversionRate;
    public $tag_id;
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
                        $q->where('tag_id', $this->tag_id);
                    });
                })
                ->when($start && $end, function ($query) use ($start, $end) {
                    $query->whereBetween('kanban_tasks.updated_at', [$start, $end]);
                });
        };

        $consultations   = $baseQuery(5)->count();

        $this->totalConversion = $consultations;

        // $leadsQuery = function () use ($companyId, $start, $end) {
        //     return KanbanTask::where('kanban_tasks.user_id', $companyId)
        //         ->when($this->tag_id, function ($query) {
        //             $query->whereHas('contact.tags', function ($q) {
        //                 $q->where('tag_id', $this->tag_id);
        //             });
        //         })
        //         ->when($start && $end, function ($query) use ($start, $end) {
        //             $query->whereBetween('kanban_tasks.updated_at', [$start, $end]);
        //         });
        // };

        $queryRate = function ($listsId) use ($companyId, $start, $end) {
            return KanbanTask::where('kanban_tasks.user_id', $companyId)
                ->whereIn('list_id', $listsId)
                ->when($this->tag_id, function ($query) {
                    $query->whereHas('contact.tags', function ($q) {
                        $q->where('tag_id', $this->tag_id);
                    });
                })
                ->when($start && $end, function ($query) use ($start, $end) {
                    $query->whereBetween('kanban_tasks.updated_at', [$start, $end]);
                });
        };

        $rateNumbers = $queryRate([3,4,5,6,7])->count();

        // $totalLeads = $leadsQuery()->count();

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

            return view('livewire.companies.conversation-pipeline-consultation',
                [
                    'nameCard' => $this->nameCard
                ]
        );
    }
}
