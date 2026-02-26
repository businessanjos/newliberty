<?php

namespace App\Livewire\Contacts\CustomFields;

use App\Models\CustomField;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search = '';
    protected $listeners = ['fieldUpdated' => 'loadCustomFields'];

    public function mount()
    {
        $this->loadCustomFields();
    }

    public function loadCustomFields()
    {
        return CustomField::where('company_id', session('company_id'))->orderBy('label')
            ->when($this->search, function ($query) {
                $query->where('label', 'like', '%' . $this->search . '%');
            });
    }

    public function delete($id)
    {
        $field = CustomField::findOrFail($id);
        $field->delete();

        $this->loadCustomFields();
        session()->flash('message', 'Campo personalizado removido com sucesso.');
    }

    public function render()
    {   
        $customFields = $this->loadCustomFields()->paginate(10);
        return view('livewire.contacts.custom-fields.index', compact('customFields'));
    }
}
