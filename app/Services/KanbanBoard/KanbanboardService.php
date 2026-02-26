<?php

namespace App\Services\KanbanBoard;

use App\Models\KanbanBoard;

class KanbanboardService 
{
    public function create($name)
    {
        try {
            $kanbanBoard = new KanbanBoard();
            $kanbanBoard->name = $name;
            $kanbanBoard->company_id = session('company_id');
            $kanbanBoard->save();
            return $kanbanBoard;
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function update($id, $name)
    {  
        try {
            $kanbanBoard = KanbanBoard::find($id);
            $kanbanBoard->name = $name;
            $kanbanBoard->save();
        } catch (\Throwable $th) {
            throw $th;
        }
    }
}