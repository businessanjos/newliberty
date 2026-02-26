<?php

namespace App\Livewire\Admin;

use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

class SupportTable extends Component
{

    use WithPagination;

    protected $paginationTheme = 'bootstrap';
    protected $updatesQueryString = ['search'];
    public $search = '';
    public $itemId;

    public function updatingSearch()
    {
        $this->resetPage();
    }



     #[On('delete')]
    public function delete()
    {

        $support = User::where('id', $this->itemId)->first();

        if ($support) {
            $support->delete();
        }
    }

    public function render()
    {
        $supports = User::role('support')->where(function ($query) {
                $query->where('name', 'like', '%' . $this->search . '%');
            })->paginate(10);
        

        return view('livewire.admin.support-table', compact('supports'));
    }
}
