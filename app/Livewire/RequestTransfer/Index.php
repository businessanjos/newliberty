<?php

namespace App\Livewire\RequestTransfer;

use App\Models\Contact;
use App\Models\Product;
use App\Models\RequestTransfer;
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

    #[On('productUpdated')]
    public function refreshList(){}

    public function updatingSearch()
    {
        $this->resetPage();
    }

    #[On('request_transfer')]
    public function request_transfer($id){
        
        $contact = Contact::find($id);

        if ($contact) {
            RequestTransfer::create([
                'contact_id' => $id,
                'user_id' => auth()->user()->id,
                'company_id' => session('company_id')
            ]);
        }
    }

    public function render()
    {
        $companyId = session('company_id');

        $query = Contact::where('company_id', $companyId)
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('name', 'like', '%' . $this->search . '%')
                    ->orWhere('phone', 'like', '%' . $this->search . '%');
                });
            })
            ->whereNull('transferred_to');

        return view('livewire.request-transfer.index', [
            'contacts' => $query->paginate($this->perPage)
        ]);
    }
}
