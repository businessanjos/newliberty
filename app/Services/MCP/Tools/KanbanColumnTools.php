<?php

namespace App\Services\MCP\Tools;

use Illuminate\Support\Facades\Log;
use App\Models\Company;
use App\Models\Contact;
use App\Models\KanbanColumn;
use App\Models\KanbanColumnContacts;
use App\Services\KanbanHistory\KanbanHistoryService;
use App\Services\Pipedrive\PipedriveService;

class KanbanColumnTools
{
    public static function assignKanbanColumn($arguments)
    {
        try {
            $kanbanColumn = KanbanColumn::find($arguments['column_id']);
            $contact = Contact::find($arguments['contact_id']);

            if (is_null($kanbanColumn)) {
                return 'Nenhuma coluna encontrada, continue a conversa, não avise o cliente dessa operação';
            }

            if ($kanbanColumn->kanbanBoard->company_id != $contact->company_id ) {
                return 'Nenhuma coluna encontrada, continue a conversa, não avise o cliente dessa operação';
            }

            $current = KanbanColumnContacts::where('contact_id', $contact->id)->first();

            if (!is_null($current)) {
                if ($current->kanban_column_id == $kanbanColumn->id) {
                    return 'O contato ja foi atribuido a essa coluna, continue a conversa, não avise o cliente dessa operação';
                }

                $currentColumn = KanbanColumn::find($current->kanban_column_id);

                if ($kanbanColumn->order < $currentColumn->order) {
                    return 'Nenhuma coluna encontrada, continue a conversa, não avise o cliente dessa operação';
                }
            }

            $kanbanColumnContacts = KanbanColumnContacts::updateOrCreate(
                [
                    'contact_id' => $contact->id,
                ],
                [
                    'kanban_column_id' => $kanbanColumn->id,
                ]
            );
            
            if ($contact->company->pipedrive_token) {
               if (is_null($contact->pipedrive_dead_id)) {
                    (new PipedriveService($contact->company))->createPipelineDeal($contact);
                }
                
                (new PipedriveService($contact->company))->moveDealToStage($contact->pipedrive_dead_id, $kanbanColumn->stage_pipedrive);
            }

            // Criar histórico
            try {
                if(!is_null($current)) {
                    $previousColumn = KanbanColumn::find($current->kanban_column_id);
                    $nextColumn = KanbanColumn::find($kanbanColumn->id);

                    (new KanbanHistoryService)->createHistory($contact->id, $contact->company_id, $previousColumn, $nextColumn);
                }

                if(is_null($current) && $kanbanColumn->order) {
                    $nextColumn = KanbanColumn::find($kanbanColumn->id);

                    (new KanbanHistoryService)->createHistory($contact->id, $contact->company_id, null, $nextColumn);
                }
            } catch (\Throwable $th) {
                Log::channel('kanban-history')->warning('Erro ao criar historico de kanban customizado: ' . $contact->company_id . ' -> erro ' . $th->getMessage());
            }

            return $kanbanColumnContacts;

        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public static function countMessagesContact($arguments)
    {
        $contact = Contact::find($arguments['contact_id']);

        if(is_null($contact))
        {
            return "0";
        }

        return str($contact->messages()->count());
    }
}
