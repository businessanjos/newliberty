<?php

namespace App\Livewire\Companies;

use App\Models\KanbanHistory;
use App\Models\KanbanTask;
use Livewire\Attributes\Isolate;
use Livewire\Attributes\On;
use Livewire\Component;

#[Isolate]
class FunnelConversationPipelineScheduling extends Component
{
    public $totalConversion;
    public $totalConversionRate;
    public $contacts_passed;
    public $tag_id = [ ];

    public function placeholder()
    {
        return view('placeholders.companies.funnel-conversations-pipeline-scheduling');
    }

    private function getPeriodRange($filters)
    {
        if (!isset($filters['filterPeriod'])) {
            return null; // sem filtro de datas
        }

        switch ($filters['filterPeriod']) {
            case 'today':
                return [now()->startOfDay(), now()->endOfDay()];

            case 'week':
                return [now()->startOfWeek(), now()->endOfWeek()];

            case 'month':
                return [now()->startOfMonth(), now()->endOfMonth()];

            case 'quarter':
                return [now()->startOfQuarter(), now()->endOfQuarter()];

            case 'year':
                return [now()->startOfYear(), now()->endOfYear()];

            case 'custom':
                if (!empty($filters['customStartDate']) && !empty($filters['customEndDate'])) {
                    return [$filters['customStartDate'], $filters['customEndDate']];
                }
                return null;
        }

        return null;
    }

    #[On('updateFilters')]
    public function getInfos($filters) {
        $filters['filterPeriod'] = $filters['filterPeriod'] ?? 'today';
        if (isset($filters['tag_id'])) {
            $this->tag_id = $filters['tag_id'];
        }
        $companyId = session('company_id');

        $periodRange = $this->getPeriodRange($filters);

        // Numero para total de Agendamentos
        $schedulingsQuery = KanbanTask::selectRaw('kanban_lists.title, COUNT(*) as total')
            ->join('contacts', 'contacts.id', '=', 'kanban_tasks.contact_id')
            ->join('kanban_lists', 'kanban_lists.id', '=', 'kanban_tasks.list_id')
            ->when($this->tag_id, function ($query) {
                $query->whereHas('contact.tags', function ($q) {
                    $q->whereIn('tags.id', $this->tag_id);
                });
            })
            ->where('contacts.company_id', $companyId)
            // ->where('contacts.user_id', null)
            ->where('kanban_lists.title', 'Agendamentos');

        $totalSchedulings = KanbanTask::where('kanban_tasks.user_id', $companyId)
            ->where('list_id', '>=', 2)
            ->when($this->tag_id, function ($query) {
                $query->whereHas('contact.tags', function ($q) {
                    $q->whereIn('tags.id', $this->tag_id);
                });
            });

        // Query base para total de leads
        // $leadsQuery = KanbanTask::selectRaw('kanban_lists.title, COUNT(*) as total')
        //     ->join('contacts', 'contacts.id', '=', 'kanban_tasks.contact_id')
        //     ->join('kanban_lists', 'kanban_lists.id', '=', 'kanban_tasks.list_id')
        //     ->when($this->tag_id, function ($query) {
        //         $query->whereHas('contact.tags', function ($q) {
        //             $q->where('tag_id', $this->tag_id);
        //         });
        //     })
        //     ->where('contacts.company_id', $companyId);

        if ($periodRange) {
            $schedulingsQuery->whereBetween('kanban_tasks.updated_at', $periodRange);
            // $leadsQuery->whereBetween('kanban_tasks.updated_at', $periodRange);
            $totalSchedulings->whereBetween('kanban_tasks.updated_at', $periodRange);
        }

        $schedulings = $schedulingsQuery->count();
        $this->totalConversion = $schedulings;

        // $leads = $leadsQuery->count() ?? 0; // esse numero como base para a conversão x totalschedulings
        $this->contacts_passed = KanbanHistory::where('company_id', session('company_id'))->where('previous_column_type', 'App\Models\KanbanList')->where('previous_column_id', 3)->count() ?? 0;

        $totalSchedulingsRate = $totalSchedulings->count();

        $this->totalConversionRate = ($schedulings > 0 && $totalSchedulingsRate > 0)
            ? round(($schedulings / $totalSchedulingsRate) * 100, 0)
            : 0;
    }

    public function mount()
    {
        $this->getInfos([]);
    }

    public function render()
    {
        return view('livewire.companies.funnel-conversation-pipeline-scheduling');
    }
}
