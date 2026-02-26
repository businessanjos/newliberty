<?php

namespace App\Livewire\Companies;

use App\Models\KanbanHistory;
use App\Models\KanbanTask;
use Livewire\Attributes\Isolate;
use Livewire\Attributes\On;
use Livewire\Component;

#[Isolate]
class FunnelConversationPipelineMessages extends Component
{
    public $totalConversion;
    public $contacts_passed;
    public $tag_id = [ ];

    public function placeholder()
    {
        return view('placeholders.companies.funnel-conversations-pipeline-message');
    }

    #[On('updateFilters')]
    public function getInfos($filters)
    {
        $filters['filterPeriod'] = $filters['filterPeriod'] ?? 'today';
        $companyId = session('company_id');
        $this->tag_id = $filters['tag_id'] ?? [];

        $start = null;
        $end   = null;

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
        }

        $conversations = KanbanTask::where('kanban_tasks.user_id', $companyId)
            ->when($this->tag_id, function ($query) {
                $query->whereHas('contact.tags', function ($q) {
                    $q->whereIn('tags.id', $this->tag_id);
                });
            });

        if ($start && $end) {
            $conversations->whereBetween('kanban_tasks.updated_at', [$start, $end]);
        }
        $this->contacts_passed = KanbanHistory::where('company_id', session('company_id'))->where('previous_column_type', 'App\Models\KanbanList')->where('previous_column_id', 1)->count() ?? 0;

        $conversations = $conversations->count();


        $this->totalConversion = $conversations;
    }

    public function mount()
    {
        $this->getInfos([]);
    }

    public function render()
    {
        return view('livewire.companies.funnel-conversation-pipeline-messages');
    }
}
