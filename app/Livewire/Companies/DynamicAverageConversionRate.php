<?php

namespace App\Livewire\Companies;

use App\Models\Company;
use App\Models\Kanban;
use App\Models\KanbanColumn;
use App\Models\KanbanColumnContacts;
use App\Models\KanbanTask;
use Livewire\Attributes\Isolate;
use Livewire\Attributes\On;
use Livewire\Component;

#[Isolate]
class DynamicAverageConversionRate extends Component
{
    public $totalConversionRate;
    public $tag_id;

    public function placeholder()
    {
        return view('placeholders.companies.dynamic-average-conversion-rate');
    }

    #[On('updateFilters')]
    public function getInfos($filters)
    {   
        $filters['filterPeriod'] = $filters['filterPeriod'] ?? 'today';
        $this->tag_id = $filters['tag_id'] ?? null;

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
        
        $columns = KanbanColumn::where('kanban_board_id', session('kanbanBoardId'))->pluck('id')->toArray();
        $columnIsConversion = KanbanColumn::where('kanban_board_id', session('kanbanBoardId'))->where('is_conversion', true)->first()->id ?? null;
        
        $contactsAll = KanbanColumnContacts::whereIn('kanban_column_id', $columns)
            ->when($this->tag_id, function ($query) {
                $query->whereHas('contact.tags', function ($q) {
                    $q->where('tag_id', $this->tag_id);
                });
            });

        $contactsInConversion = KanbanColumnContacts::where('kanban_column_id', $columnIsConversion)
            ->when($this->tag_id, function ($query) {
                $query->whereHas('contact.tags', function ($q) {
                    $q->where('tag_id', $this->tag_id);
                });
            });

        if ($start && $end) {
            $contactsAll = $contactsAll->whereBetween('updated_at', [$start, $end]);
            $contactsInConversion = $contactsInConversion->whereBetween('updated_at', [$start, $end]);
        }
        $this->totalConversionRate = ($contactsAll->count() > 0 && $contactsInConversion->count() > 0)
            ? round(($contactsInConversion->count() / $contactsAll->count()) * 100, 0)
            : 0;
        
    }

    public function mount()
    {
        $this->getInfos([]);
    }

    public function render()
    {
        return view('livewire.companies.dynamic-average-conversion-rate');
    }
}
