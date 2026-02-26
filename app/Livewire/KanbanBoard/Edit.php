<?php

namespace App\Livewire\KanbanBoard;

use App\Models\KanbanBoard;
use App\Services\KanbanBoard\KanbanboardService;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithPagination;

class Edit extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    #[Validate('required', as: 'Nome é obrigatorio')] 
    public $name; 

    public $kanbanBoardId;

    public function mount($kanbanBoardId)
    {
        $kanbanBoard = KanbanBoard::find($kanbanBoardId);
        $this->name = $kanbanBoard->name;
    }
    
    public function update()
    {
        try {
            (new KanbanboardService)->update($this->kanbanBoardId, $this->name);
            session()->flash('success', 'Kanban atualizado com sucesso!');
        } catch (\Exception $e) {
            session()->flash('error', $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.kanban_board.edit');
    }
}