<?php

namespace App\Livewire\Companies;

use App\Models\KanbanTask;
use Livewire\Attributes\Isolate;
use Livewire\Attributes\On;
use Livewire\Component;
use Modules\Wpbox\Models\Message;

#[Isolate]
class ConversationPipelineMessages extends Component
{
    public $totalConversion;
    public $tag_id = [ ];

    public function placeholder()
    {
        return view('placeholders.companies.conversations-pipeline-message');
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
       

        $conversations = $conversations->count();

        $this->totalConversion = $conversations;
    }

    public function mount()
    {
        $this->getInfos([]);
    }

    public function render()
    {
        return view('livewire.companies.conversation-pipeline-messages');
    }
}
