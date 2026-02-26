<?php

namespace App\Livewire\Companies;

use App\Enums\ModelKanban;
use App\Helpers\Date\FormatMinutesToText;
use App\Helpers\Date\GetPeriodFilter;
use App\Models\KanbanHistory;
use Livewire\Attributes\On;
use Livewire\Component;
use Illuminate\Support\Facades\Log;

class LeadToAgendamento extends Component
{
    public $average;

    #[On('updateFilters')]
    public function getInfos($filters)
    {
        try {
            $companyId = session('company_id');

            $period = GetPeriodFilter::getPeriodFilter($filters);

            $avg = KanbanHistory::query()
                ->join('contacts', 'contacts.id', '=', 'kanban_history.contact_id')
                ->where('kanban_history.next_column_type', ModelKanban::KanbanDefault)
                ->where('kanban_history.next_column_id', 3)
                ->where('kanban_history.company_id', $companyId);

                if(!empty($period)) {
                    $avg->whereBetween('kanban_history.created_at', [$period['start'], $period['end']]);
                }

                if(!empty($filters['tag_id'])) {
                    $avg->whereHas('contact.tags', function ($query) use ($filters) {
                        $query->whereIn('tags.id', $filters['tag_id']);
                    });
                }

                $avg->selectRaw(
                    'FLOOR(AVG(TIMESTAMPDIFF(MINUTE, contacts.created_at, kanban_history.created_at))) as avg_minutes'
                );

            $minutes = $avg->pluck('avg_minutes')->first() ?? 0;

            $timeFormated = FormatMinutesToText::formatMinutesToText($minutes);

            $this->average = $timeFormated ?? "Sem informação";

            return;
        } catch (\Throwable $th) {
            Log::channel('kanban-history')->warning('Erro ao buscar media de lead para agendamento: ' . $companyId . ' -> erro ' . $th->getMessage());
            // dump($th);
        }
    }

    public function mount()
    {
        $this->getInfos([]);
    }

    public function render()
    {
        return view('livewire.companies.lead-to-agendamento');
    }
}
