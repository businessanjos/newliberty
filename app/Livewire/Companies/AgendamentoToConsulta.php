<?php

namespace App\Livewire\Companies;

use App\Enums\ModelKanban;
use App\Helpers\Date\FormatMinutesToText;
use App\Helpers\Date\GetPeriodFilter;
use App\Models\KanbanHistory;
use Livewire\Attributes\On;
use Livewire\Component;
use Illuminate\Support\Facades\Log;

class AgendamentoToConsulta extends Component
{
    public $average;

    #[On('updateFilters')]
    public function getInfos($filters)
    {
        try {
            $companyId = session('company_id');
            $period = GetPeriodFilter::getPeriodFilter($filters);

            $avgQuery = KanbanHistory::query()
                ->from('kanban_history', 'kh_saida')
                ->where('kh_saida.previous_column_id', 3)
                ->where('kh_saida.next_column_id', 5)
                ->where('kh_saida.company_id', $companyId)
                ->where('kh_saida.previous_column_type', ModelKanban::KanbanDefault);

            $avgQuery->join('kanban_history as kh_entrada', function ($join) {
                $join->on('kh_entrada.contact_id', '=', 'kh_saida.contact_id')
                    ->where('kh_entrada.next_column_id', 3)
                    ->where('kh_entrada.previous_column_type', ModelKanban::KanbanDefault);

                $join->on('kh_entrada.created_at', '<', 'kh_saida.created_at');
            });

            $avgQuery->join('contacts', 'contacts.id', '=', 'kh_saida.contact_id');

            if (!empty($period)) {
                $avgQuery->whereBetween('kh_saida.created_at', [$period['start'], $period['end']]);
            }

            if (!empty($filters['tag_id'])) {
                $avgQuery->join('contacts_tags', 'contacts.id', '=', 'contacts_tags.contact_id')
                        ->whereIn('tags.id', $filters['tag_id']);
            }

            $avgQuery->selectRaw(
                'FLOOR(AVG(TIMESTAMPDIFF(MINUTE, kh_entrada.created_at, kh_saida.created_at))) as avg_minutes'
            );

            $minutes = $avgQuery->pluck('avg_minutes')->first() ?? 0;

            $timeFormated = FormatMinutesToText::formatMinutesToText($minutes);

            $this->average = $timeFormated ?? "Sem informação";

            return;
        } catch (\Throwable $th) {
            Log::channel('kanban-history')->warning('Erro ao buscar media de agendamento para consulta: ' . $companyId . ' -> erro ' . $th->getMessage());
            // dump($th);
        }
    }

    public function mount()
    {
        $this->getInfos([]);
    }

    public function render()
    {
        return view('livewire.companies.agendamento-to-consulta');
    }
}
