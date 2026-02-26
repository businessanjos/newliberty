<?php

namespace App\Services\KanbanHistory;

use App\Models\KanbanHistory;
use Illuminate\Support\Facades\Log;

class KanbanHistoryService
{
    public function createHistory(
        $contactId,
        $companyId,
        $previousColumn,
        $nextColumn
    )
    {
        try {
            $kanbanHistory = KanbanHistory::create([
                'company_id' => $companyId,
                'contact_id' => $contactId,

                'previous_column_id'   => $previousColumn ? $previousColumn->id : null,
                'previous_column_type' => $previousColumn ? $previousColumn::class : null,

                'next_column_id'       => $nextColumn->id,
                'next_column_type'     => $nextColumn::class,
            ]);

            return $kanbanHistory;
        } catch (\Throwable $th) {
            Log::channel('kanban-history')->warning('Erro ao criar histórico do kanban, company: ' . $companyId . ', contato: ' . $contactId . ' -> erro ' . $th->getMessage());
        }

    }
}
