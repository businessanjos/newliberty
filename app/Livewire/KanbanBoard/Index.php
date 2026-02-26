<?php

namespace App\Livewire\KanbanBoard;

use App\Models\KanbanBoard;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $itemId;

    public $search = '';

    public function getKanbans()
    {
        return 
        KanbanBoard::where('company_id', session('company_id'))
        ->when($this->search, function ($query) {
            $query->where('name', 'like', '%' . $this->search . '%');
        });
    }

    #[On('delete')]
    public function delete()
    {
        $kanban = KanbanBoard::where('id', $this->itemId)->first();
        if ($kanban) {
            $kanban->delete();
            $this->getKanbans();
        }
    }

    public function render()
    {
        return view('livewire.kanban_board.index', ['kanbans' => $this->getKanbans()->paginate(10)]);
    }
}
