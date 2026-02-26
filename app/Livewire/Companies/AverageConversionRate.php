<?php

namespace App\Livewire\Companies;

use App\Models\Company;
use App\Models\KanbanTask;
use Livewire\Attributes\Isolate;
use Livewire\Attributes\On;
use Livewire\Component;

#[Isolate]
class AverageConversionRate extends Component
{
    public $totalConversionRate;
    public $tag_id;

    public function placeholder()
    {
        return view('placeholders.companies.average-conversion-rate');
    }

    #[On('updateFilters')]
    public function getInfos($filters) {
        $filters['filterPeriod'] = $filters['filterPeriod'] ?? 'today';
        $companyId = session('company_id');
        $this->tag_id = $filters['tag_id'] ?? null;

        if (isset($filters['filterPeriod']) && $filters['filterPeriod'] == 'today') {
           $conversations = KanbanTask::selectRaw('kanban_lists.title, COUNT(*) as total')
                ->join('contacts', 'contacts.id', '=', 'kanban_tasks.contact_id')
                ->join('kanban_lists', 'kanban_lists.id', '=', 'kanban_tasks.list_id')
                ->when($this->tag_id, function ($query) {
                    $query->whereHas('contact.tags', function ($q) {
                        $q->whereIn('tags.id', $this->tag_id);
                    });
                })
                ->where('contacts.company_id', $companyId)
                // ->where('contacts.user_id', null)
                ->where('kanban_lists.title', 'Conversas')
                ->whereDate('kanban_tasks.updated_at', date('Y-m-d'))
                ->groupBy('kanban_lists.title')
                ->value('total') ?? 0;

            $pos_conversations = KanbanTask::where('kanban_tasks.user_id', $companyId)
                ->where('list_id', '>', 2)
                ->when($this->tag_id, function ($query) {
                    $query->whereHas('contact.tags', function ($q) {
                        $q->whereIn('tags.id', $this->tag_id);
                    });
                })
                ->whereDate('kanban_tasks.updated_at', date('Y-m-d'))
                ->count();

            $this->totalConversionRate =
            $conversations && $pos_conversations > 0
            ? round(($pos_conversations / ($conversations + $pos_conversations)) * 100, 0) : 0;
            return;
        }

        // Filtro semanal 
        if (isset($filters['filterPeriod']) && $filters['filterPeriod'] == 'week') {
            $conversations = KanbanTask::selectRaw('kanban_lists.title, COUNT(*) as total')
                ->join('contacts', 'contacts.id', '=', 'kanban_tasks.contact_id')
                ->join('kanban_lists', 'kanban_lists.id', '=', 'kanban_tasks.list_id')
                ->when($this->tag_id, function ($query) {
                    $query->whereHas('contact.tags', function ($q) {
                        $q->whereIn('tags.id', $this->tag_id);
                    });
                })
                ->where('contacts.company_id', $companyId)
                // ->where('contacts.user_id', null)
                ->where('kanban_lists.title', 'Conversas')
                ->whereBetween('kanban_tasks.updated_at', [now()->startOfWeek(), now()->endOfWeek()])
                ->groupBy('kanban_lists.title')
                ->value('total') ?? 0;

            $pos_conversations = KanbanTask::where('kanban_tasks.user_id', $companyId)
                ->where('list_id', '>', 2)
                ->when($this->tag_id, function ($query) {
                    $query->whereHas('contact.tags', function ($q) {
                        $q->whereIn('tags.id', $this->tag_id);
                    });
                })
                ->whereBetween('kanban_tasks.updated_at', [now()->startOfWeek(), now()->endOfWeek()])
                ->count();

            $this->totalConversionRate =
            $conversations && $pos_conversations > 0
            ? round(($pos_conversations / ($conversations + $pos_conversations)) * 100, 0) : 0;
            return;
        }

        // filtro mensal
        if (isset($filters['filterPeriod']) && $filters['filterPeriod'] == 'month') {
            $conversations = KanbanTask::selectRaw('kanban_lists.title, COUNT(*) as total')
                ->join('contacts', 'contacts.id', '=', 'kanban_tasks.contact_id')
                ->join('kanban_lists', 'kanban_lists.id', '=', 'kanban_tasks.list_id')
                ->when($this->tag_id, function ($query) {
                    $query->whereHas('contact.tags', function ($q) {
                        $q->whereIn('tags.id', $this->tag_id);
                    });
                })
                ->where('contacts.company_id', $companyId)
                // ->where('contacts.user_id', null)
                ->where('kanban_lists.title', 'Conversas')
                ->whereBetween('kanban_tasks.updated_at', [now()->startOfMonth(), now()->endOfMonth()])
                ->groupBy('kanban_lists.title')
                ->value('total') ?? 0;

            $pos_conversations = KanbanTask::where('kanban_tasks.user_id', $companyId)
                ->where('list_id', '>', 2)
                ->when($this->tag_id, function ($query) {
                    $query->whereHas('contact.tags', function ($q) {
                        $q->whereIn('tags.id', $this->tag_id);
                    });
                })
                ->whereBetween('kanban_tasks.updated_at', [now()->startOfMonth(), now()->endOfMonth()])
                ->count();

            $this->totalConversionRate =
            $conversations && $pos_conversations > 0
            ? round(($pos_conversations / ($conversations + $pos_conversations)) * 100, 0) : 0;
            return;
        }

        // Filtro trimestral
        if (isset($filters['filterPeriod']) && $filters['filterPeriod'] == 'quarter') {
            $conversations = KanbanTask::selectRaw('kanban_lists.title, COUNT(*) as total')
                ->join('contacts', 'contacts.id', '=', 'kanban_tasks.contact_id')
                ->join('kanban_lists', 'kanban_lists.id', '=', 'kanban_tasks.list_id')
                ->when($this->tag_id, function ($query) {
                    $query->whereHas('contact.tags', function ($q) {
                        $q->whereIn('tags.id', $this->tag_id);
                    });
                })
                ->where('contacts.company_id', $companyId)
                // ->where('contacts.user_id', null)
                ->where('kanban_lists.title', 'Conversas')
                ->whereBetween('kanban_tasks.updated_at', [now()->startOfQuarter(), now()->endOfQuarter()])
                ->groupBy('kanban_lists.title')
                ->value('total') ?? 0;

            $pos_conversations = KanbanTask::where('kanban_tasks.user_id', $companyId)
                ->where('list_id', '>', 2)
                ->when($this->tag_id, function ($query) {
                    $query->whereHas('contact.tags', function ($q) {
                        $q->whereIn('tags.id', $this->tag_id);
                    });
                })
                ->whereBetween('kanban_tasks.updated_at', [now()->startOfQuarter(), now()->endOfQuarter()])
                ->count();

            $this->totalConversionRate =
            $conversations && $pos_conversations > 0
            ? round(($pos_conversations / ($conversations + $pos_conversations)) * 100, 0) : 0;
            return;
        }

        // Filtro anual
        if (isset($filters['filterPeriod']) && $filters['filterPeriod'] == 'year') {
            $conversations = KanbanTask::selectRaw('kanban_lists.title, COUNT(*) as total')
                ->join('contacts', 'contacts.id', '=', 'kanban_tasks.contact_id')
                ->join('kanban_lists', 'kanban_lists.id', '=', 'kanban_tasks.list_id')
                ->when($this->tag_id, function ($query) {
                    $query->whereHas('contact.tags', function ($q) {
                        $q->whereIn('tags.id', $this->tag_id);
                    });
                })
                ->where('contacts.company_id', $companyId)
                // ->where('contacts.user_id', null)
                ->where('kanban_lists.title', 'Conversas')
                ->whereBetween('kanban_tasks.updated_at', [now()->startOfYear(), now()->endOfYear()])
                ->groupBy('kanban_lists.title')
                ->value('total') ?? 0;

            $pos_conversations = KanbanTask::where('kanban_tasks.user_id', $companyId)
                ->where('list_id', '>', 2)
                ->when($this->tag_id, function ($query) {
                    $query->whereHas('contact.tags', function ($q) {
                        $q->whereIn('tags.id', $this->tag_id);
                    });
                })
                ->whereBetween('kanban_tasks.updated_at', [now()->startOfYear(), now()->endOfYear()])
                ->count();

            $this->totalConversionRate =
            $conversations && $pos_conversations > 0
            ? round(($pos_conversations / ($conversations + $pos_conversations)) * 100, 0) : 0;
            return;
        }

        // Filtro customizado
        if (isset($filters['filterPeriod']) && $filters['filterPeriod'] == 'custom') {
            $conversations = KanbanTask::selectRaw('kanban_lists.title, COUNT(*) as total')
                ->join('contacts', 'contacts.id', '=', 'kanban_tasks.contact_id')
                ->join('kanban_lists', 'kanban_lists.id', '=', 'kanban_tasks.list_id')
                ->when($this->tag_id, function ($query) {
                    $query->whereHas('contact.tags', function ($q) {
                        $q->whereIn('tags.id', $this->tag_id);
                    });
                })
                ->where('contacts.company_id', $companyId)
                // ->where('contacts.user_id', null)
                ->where('kanban_lists.title', 'Conversas')
                ->whereBetween('kanban_tasks.updated_at', [$filters['customStartDate'], $filters['customEndDate']])
                ->groupBy('kanban_lists.title')
                ->value('total') ?? 0;

            $pos_conversations = KanbanTask::where('kanban_tasks.user_id', $companyId)
                ->where('list_id', '>', 2)
                ->when($this->tag_id, function ($query) {
                    $query->whereHas('contact.tags', function ($q) {
                        $q->whereIn('tags.id', $this->tag_id);
                    });
                })
                ->whereBetween('kanban_tasks.updated_at', [$filters['customStartDate'], $filters['customEndDate']])
                ->count();

            $this->totalConversionRate =
            $conversations && $pos_conversations > 0
            ? round(($pos_conversations / ($conversations + $pos_conversations)) * 100, 0) : 0;
            return;
        }

        // Sem filtro 
        if (empty($filters['filterPeriod'])) {
            $conversations = KanbanTask::selectRaw('kanban_lists.title, COUNT(*) as total')
                ->join('contacts', 'contacts.id', '=', 'kanban_tasks.contact_id')
                ->join('kanban_lists', 'kanban_lists.id', '=', 'kanban_tasks.list_id')
                ->when($this->tag_id, function ($query) {
                    $query->whereHas('contact.tags', function ($q) {
                        $q->whereIn('tags.id', $this->tag_id);
                    });
                })
                ->where('contacts.company_id', $companyId)
                // ->where('contacts.user_id', null)
                ->where('kanban_lists.title', 'Conversas')
                ->groupBy('kanban_lists.title')
                ->value('total') ?? 0;

            $pos_conversations = KanbanTask::where('kanban_tasks.user_id', $companyId)
            ->where('list_id', '>', 2)
            ->when($this->tag_id, function ($query) {
                    $query->whereHas('contact.tags', function ($q) {
                        $q->whereIn('tags.id', $this->tag_id)
                         ->whereNull('tags.deleted_at');
                    });
                })
            ->count();

            $this->totalConversionRate =
            $conversations && $pos_conversations > 0
            ? round(($pos_conversations / ($conversations + $pos_conversations)) * 100, 0) : 0;
            return;
        }
        
    }

    public function mount()
    {
        $this->getInfos([]);
    }

    public function render()
    {
        return view('livewire.companies.average-conversion-rate');
    }
}
