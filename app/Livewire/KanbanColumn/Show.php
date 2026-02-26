<?php

namespace App\Livewire\KanbanColumn;

use App\Models\KanbanColumn;
use Livewire\Component;

class Show extends Component
{
    public $showModal = false;
    public $columns;
    public $kanban_board_id;

    protected $listeners = [
        'openShowKanbanColumn' => 'openModal',
        'columnUpdated' => 'refreshColumns'
    ];

    public function openModal($kanbanBoardId)
    {
        $this->kanban_board_id = $kanbanBoardId;
        $this->refreshColumns(); 
        $this->showModal = true;
    }

    public function refreshColumns()
    {
        if ($this->kanban_board_id) {
            $this->columns = KanbanColumn::where('kanban_board_id', $this->kanban_board_id)
                                        ->orderBy('order', 'asc') 
                                        ->get();
        }
    }

    public function deleteKanbanColumn($columnId)
    {
        $column = KanbanColumn::find($columnId);

        if ($column && $column->kanban_board_id == $this->kanban_board_id) {
            
            $column->delete();

            $this->refreshColumns();
            $this->dispatch('kanbanUpdated'); 
            $this->dispatch('columnCreated')->to(Index::class);
        }
    }

    public function render()
    {
        return view('livewire.kanban_column.show');
    }
}