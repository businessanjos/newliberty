<?php

namespace App\Http\Controllers;

class KanbanColumnController extends Controller
{
    public function index()
    {
        return view('kanban_column.index');  
    }

    public function create()
    {
        return view('kanban_column.create');  
    }

    public function edit($kanbanBoardId)
    {
        return view('livewire.kanban_column.partials.edit', compact('kanbanBoardId'));  
    }
 
}
