<?php

namespace App\Http\Controllers;

class KanbanBoardController extends Controller
{
    public function index()
    {
        return view('kanban_board.index');  
    }

    public function create()
    {
        return view('kanban_board.create');  
    }

    public function edit($kanbanBoardId)
    {
        return view('livewire.kanban_board.partials.edit', compact('kanbanBoardId'));  
    }
 
}
