<?php

namespace App\Services\Negotiation;

use App\Models\KanbanColumnContacts;
use App\Models\KanbanTask;
use Illuminate\Support\Facades\DB;

class EditRelationWithKanban
{
    public function edit($old_kanban_type, $new_kanban_type, $new_column_id, $negotiation_id, $contact_id)
    {
        try {
            if($old_kanban_type == 'App\Models\KanbanList' && $old_kanban_type == $new_kanban_type) {
                DB::beginTransaction();
                KanbanTask::where('negotiation_id', $negotiation_id)->update(['list_id' => $new_column_id]);
                DB::commit();
                return;
            }

            if($old_kanban_type == 'App\Models\KanbanList' && $old_kanban_type != $new_kanban_type) {
                DB::beginTransaction();
                KanbanTask::where('negotiation_id', $negotiation_id)->delete();
                (new CreateRelationWithKanban)->save($new_kanban_type, $new_column_id, $negotiation_id, $contact_id);
                DB::commit();
                return;
            }

            if($old_kanban_type == 'App\Models\KanbanBoard' && $old_kanban_type == $new_kanban_type) {
                DB::beginTransaction();
                KanbanColumnContacts::where('negotiation_id', $negotiation_id)->update(['kanban_column_id' => $new_column_id]);
                DB::commit();
                return;
            }

            if($old_kanban_type == 'App\Models\KanbanBoard' && $old_kanban_type != $new_kanban_type) {
                DB::beginTransaction();
                KanbanColumnContacts::where('negotiation_id', $negotiation_id)->delete();
                (new CreateRelationWithKanban)->save($new_kanban_type, $new_column_id, $negotiation_id, $contact_id);
                DB::commit();
                return;
            }
        } catch (\Throwable $th) {
            throw $th;
        }
    }
}
