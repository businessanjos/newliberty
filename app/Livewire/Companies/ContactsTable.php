<?php

namespace App\Livewire\Companies;

use App\Models\Company;
use App\Models\Question;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;
use Modules\Contacts\Models\Contact;

class ContactsTable extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap';
    public $search = '';
    public $sortField = 'name';
    public $sortDirection = 'asc';
    public $itemId;

    #[On('delete')]
    public function delete()
    {
        $contact = Contact::where('id', $this->itemId)->first();
        if ($contact) {
            $contact->delete();
        }
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

   
    public function render()
    {
        $company = Company::find(session('company_id'));

        $contacts = Contact::where('company_id', $company->id)
            ->where(function ($query) {
                $query->where('name', 'like', '%' . $this->search . '%');
            })
            ->paginate(10);

        return view('livewire.companies.contacts-table', [
            'contacts' => $contacts,
        ]);
    }
}
