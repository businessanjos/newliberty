<?php

namespace App\Services\Negotiation;

use App\Models\KanbanColumnContacts;
use App\Models\KanbanTask;

class CreateRelationWithKanban
{
    public function save($kanban_type, $column_id, $negotiation_id, $contact_id)
    {
        try {
            if($kanban_type == 'App\Models\KanbanList') {
                return KanbanTask::create([
                    'contact_id' => $contact_id,
                    'order' => $contact_id,
                    'color' => 'primary',
                    'list_id' => $column_id,
                    'user_id' => session('company_id'),
                    'negotiation_id' => $negotiation_id
                ]);
            }

            if($kanban_type == 'App\Models\KanbanBoard') {
                return KanbanColumnContacts::create([
                    'contact_id' => $contact_id,
                    'order' => $contact_id,
                    'color' => 'primary',
                    'list_id' => $column_id,
                    'user_id' => session('company_id'),
                    'kanban_column_id' => $column_id
                ]);
            }
        } catch (\Throwable $th) {
            throw $th;
        }
    }
}
