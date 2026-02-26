<?php

namespace App\Livewire\KanbanColumn;

use App\Models\KanbanColumn;
use App\Services\KanbanColumn\KanbanColumnService;
use Livewire\Attributes\Validate;
use Livewire\Component;

class Edit extends Component
{
    public $showModal = false;
    public $kanbanColumnId;
    public $nameKanbanBoard;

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

    protected $listeners = [
        'openEditKanbanColumn' => 'openModal',
    ];

    public function openModal($KanbanColumnId)
    {
        $this->resetValidation();
        
        $column = KanbanColumn::find($KanbanColumnId);

        if ($column) {
            $this->kanbanColumnId = $column->id;
            $this->kanban_board_id = $column->kanban_board_id;
            $this->instructions = $column->instructions;
            $this->description = $column->description;
            $this->color = $column->color;
            $this->order = $column->order;
            $this->is_conversion = (bool) $column->is_conversion; 
            
            $this->showModal = true;
        }
    }

    public function closeModal()
    {
        $this->showModal = false;
    }

    public function update()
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

        (new KanbanColumnService)->update($this->kanbanColumnId, $kanbanColumnData);

        $this->dispatch('updateKanbanColumn');

        $this->dispatch('columnUpdated');
        $this->closeModal();
        $this->dispatch('columnCreated')->to(Index::class);
    }

    public function render()
    {
        return view('livewire.kanban_column.edit');
    }
}