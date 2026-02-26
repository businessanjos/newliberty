<?php

namespace App\Services\KanbanColumn;

use App\Models\KanbanColumn;

class KanbanColumnContactsService 
{
    public function save($kanbanColumnData)
    {
        try {
            KanbanColumn::create($kanbanColumnData);
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function update(int $id, array $data)
    {
        $column = KanbanColumn::find($id);
        if ($column) {
            $column->update($data);
        }
        return $column;
    }
}