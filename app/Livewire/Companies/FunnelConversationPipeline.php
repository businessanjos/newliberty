<?php

namespace App\Livewire\Companies;

use App\Models\KanbanHistory;
use App\Models\KanbanTask;
use Livewire\Attributes\Isolate;
use Livewire\Attributes\On;
use Livewire\Component;
use Modules\Contacts\Models\Contact;

#[Isolate]
class FunnelConversationPipeline extends Component
{
    public $totalConversion;
    public $totalConversionRate;
    public $contacts_passed;
    public $tag_id = [ ];

    public function placeholder()
    {
        return view('placeholders.companies.conversations-pipeline');
    }

    #[On('updateFilters')]
    public function getInfos($filters)
    {
        $filters['filterPeriod'] = $filters['filterPeriod'] ?? 'today';
        $this->tag_id = $filters['tag_id'] ?? [];
        $companyId = session('company_id');

        // Determina intervalo de datas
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
                $start = $filters['customStartDate'];
                $end   = $filters['customEndDate'];
                break;
            default:
                $start = null;
                $end   = null;
        }

        // Contagem de total de leads ordenados pela kanban task
        $messagesQuery = Contact::where('company_id', session('company_id'))
            ->with('KanbanTasks');

        if ($start && $end) {
            $messagesQuery->whereHas('kanbanTasks', function ($q) use ($start, $end) {
                $q->whereBetween('updated_at', [$start, $end]);
            });
        }

        $messages = $messagesQuery->count();

        // Contagem de conversas
        $conversationsQuery = KanbanTask::selectRaw('COUNT(*) as total')
            ->join('contacts', 'contacts.id', '=', 'kanban_tasks.contact_id')
            ->join('kanban_lists', 'kanban_lists.id', '=', 'kanban_tasks.list_id')
            ->when($this->tag_id, fn($q) => $q->whereHas('contact.tags',
                    fn($q) => $q->whereIn('tags.id', $this->tag_id))
                )
            ->where('contacts.company_id', $companyId)
            // ->whereNull('contacts.user_id')
            ->where('kanban_lists.title', 'Conversas');

        if ($start && $end) {
            $conversationsQuery->whereBetween('kanban_tasks.updated_at', [$start, $end]);
        }

        $conversations = $conversationsQuery->value('total') ?? 0;
        $this->contacts_passed = KanbanHistory::where('company_id', session('company_id'))->where('previous_column_type', 'App\Models\KanbanList')->where('previous_column_id', 2)->count() ?? 0;
        
        // Calcula métricas
        $this->totalConversion = $conversations;
        $this->totalConversionRate = ($messages > 0) ? round(($conversations / $messages) * 100) : 0;
    }

    public function mount()
    {
        $this->getInfos([]);
    }

    public function render()
    {
        return view('livewire.companies.funnel-conversation-pipeline');
    }
}
