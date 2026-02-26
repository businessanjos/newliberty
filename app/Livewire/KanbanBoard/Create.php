<?php

namespace App\Livewire\KanbanBoard;

use App\Services\KanbanBoard\KanbanboardService;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithPagination;

class Create extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    #[Validate('required', as: 'Nome é obrigatorio')] 
    public $name; 

    public function create()
    {
        try {
            $kanban = (new KanbanboardService)->create($this->name);
            return redirect()->route('kanban-column.index')->with('kanban_id', $kanban->id);
            session()->flash('success', 'Kanban criado com sucesso!');
            $this->reset(['name']);
        } catch (\Exception $e) {
            session()->flash('error', $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.kanban_board.create');
    }
}