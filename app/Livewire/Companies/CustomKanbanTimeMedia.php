<?php

namespace App\Livewire\Companies;

use App\Models\Contact;
use Livewire\Attributes\On;
use Livewire\Attributes\Reactive;
use Livewire\Component;

class CustomKanbanTimeMedia extends Component
{
    #[Reactive]
    public $kanbanBoardId;

    public $average = 0;

    public function mount()
    {
        $this->getData([]);
    }

    /**
     * Dispara AUTOMATICAMENTE sempre que o kanbanBoardId mudar
     */
    public function updated($value)
    {
        $this->getData([]);
    }

    #[On('updateFilters')]
    public function getData($filters)
    {
        $companyId = session('company_id');
        $kanbanId = $this->kanbanBoardId;

        // --------------------------------------------------------
        // BASE DA QUERY
        // --------------------------------------------------------
        $query = Contact::query()
            ->where('company_id', $companyId)
            ->whereHas('kanbanColumns', function ($q) use ($kanbanId) {
                $q->where('kanban_board_id', $kanbanId)
                    ->where('is_conversion', 1);
            })
            ->with(['kanbanColumns' => function ($q) use ($kanbanId) {
                $q->where('kanban_board_id', $kanbanId)
                    ->where('is_conversion', 1);
            }]);

        // --------------------------------------------------------
        // APLICA FILTROS SOMENTE SE EXISTIREM
        // --------------------------------------------------------
        if (!empty($filters)) {

            if (!empty($filters['tag_id'])) {
                $tagId = $filters['tag_id'];

                $query->whereHas('tags', function ($q) use ($tagId) {
                    $q->where('tag_id', $tagId);
                });
            }

            if (!empty($filters['filterPeriod'])) {
                $period = $filters['filterPeriod'];

                if ($period === 'month') {
                    $query->whereBetween('contacts.created_at', [
                        now()->startOfMonth(),
                        now()->endOfMonth()
                    ]);
                }

                if ($period === 'week') {
                    $query->whereBetween('contacts.created_at', [
                        now()->startOfWeek(),
                        now()->endOfWeek()
                    ]);
                }

                if ($period === 'quarter') {
                    $query->whereBetween('contacts.created_at', [
                        now()->firstOfQuarter(),
                        now()->lastOfQuarter()
                    ]);
                }

                if ($period === 'year') {
                    $query->whereBetween('contacts.created_at', [
                        now()->startOfYear(),
                        now()->endOfYear()
                    ]);
                }

                if ($period === 'custom') {
                    if (!empty($filters['customStartDate']) && !empty($filters['customEndDate'])) {
                        $query->whereBetween('contacts.created_at', [
                            $filters['customStartDate'],
                            $filters['customEndDate']
                        ]);
                    }
                }
            }
        }

        $contacts = $query->get();

        $average = $contacts->map(function ($contact) {
            $column = $contact->kanbanColumns->first();

            return $column && $column->pivot
                ? $column->pivot->updated_at->diffInMinutes($contact->created_at)
                : null;
        })
            ->filter()
            ->avg();

        $this->average = $average !== null
            ? $this->formatMinutes($average)
            : "Sem informação";
    }

    private function formatMinutes($minutes)
    {
        if ($minutes === null) {
            return "0h";
        }

        $minutes = round($minutes);

        $days = floor($minutes / 1440);
        $hours = round(($minutes % 1440) / 60);

        if ($days == 0) {
            return "{$hours}h";
        }

        return "{$days} dia" . ($days > 1 ? 's' : '') . " {$hours}h";
    }

    public function render()
    {
        return view('livewire.companies.custom-kanban-time-media', [
            'average' => $this->average,
        ]);
    }
}
