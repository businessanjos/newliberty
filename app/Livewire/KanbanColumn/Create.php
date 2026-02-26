<?php

namespace App\Livewire\KanbanColumn;

use App\Models\KanbanBoard;
use App\Models\KanbanColumn;
use App\Services\KanbanColumn\KanbanColumnService;
use Livewire\Attributes\Validate;
use Livewire\Component;

class Create extends Component
{
    #[Validate('required', 'exists:kanban_board,id')]
    public $kanban_board_id;
    #[Validate('required', as: 'Instruções')]
    public $instructions;
    #[Validate('required', as: 'Descrição')]
    public $description;
    public $color = '#000000';
    #[Validate('required', as: 'Ordem')]
    public $order;
    public $is_conversion = false;
    public $showModal = false;
    public $nameKanbanBoard;

    protected $listeners = ['openCreateKanbanColumn' => 'openModal'];

    public function openModal($kanbanBoardId)
    {
        $this->resetValidation();
        $this->reset(['instructions', 'description', 'color', 'order', 'is_conversion']);
        $this->kanban_board_id = $kanbanBoardId;
        $this->color = '#000000';
        $this->showModal = true;
        $this->nameKanbanBoard = KanbanBoard::find($kanbanBoardId)->name;
    }

    public function closeModal()
    {
        $this->showModal = false;
    }

    public function save()
    {
        $this->validate();

        $kanbanColumnData = [
            'kanban_board_id' => $this->kanban_board_id,
            'instructions' => $this->instructions,
            'description' => $this->description,
            'color' => $this->color,
            'order' => $this->order,
            'is_conversion' => $this->is_conversion,
        ];
        
        (new KanbanColumnService)->save($kanbanColumnData);

        $this->dispatch('showSuccessMessage', [
            'title' => 'Sucesso!',
            'text' => 'Coluna criada com sucesso!',
            'description' => $this->description, 
        ]);

        $this->dispatch('columnCreated');

        $this->closeModal();
    }

    public function render()
    {
        return view('livewire.kanban_column.create');
    }
}
