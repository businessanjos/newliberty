<?php

namespace App\Livewire\Products;

use App\Models\Product;
use Livewire\Attributes\On;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search = '';
    public $perPage = 10;

    #[Url]
    public $activeTab = 'ativos';

    #[On('productUpdated')]
    public function refreshList(){}

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function setTab($tab)
    {
        $this->activeTab = $tab;
        $this->resetPage();
    }

    public function render()
    {
        $companyId = session('company_id');

        $query = Product::where('company_id', $companyId)
            ->where('name', 'like', '%' . $this->search . '%');

        $query->where('active', ($this->activeTab === 'ativos'));

        return view('livewire.products.index', [
            'products' => $query->paginate($this->perPage)
        ]);
    }
}
