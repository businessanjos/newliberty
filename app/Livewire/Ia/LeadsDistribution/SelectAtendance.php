<?php

namespace App\Livewire\Ia\LeadsDistribution;

use App\Models\Company;
use App\Models\Tag;
use Livewire\Attributes\Modelable;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithPagination;
use Modules\Contacts\Models\Contact;

class SelectAtendance extends Component
{
    use WithPagination;
    protected string $paginationTheme = 'bootstrap';

    public Company $company;

    public $users;
    #[Validate('required', message: 'Selecione um atendente.')]
    public $selected_user_id;

    #[Validate('required', message: 'Selecione ao menos um contato.')]
    public $selected_contacts = [];

    public $search = '';

    public $tags = [];
    public $tag_id = null;

    #[Modelable]
    public $visible_type = 'todistribute';

    private function loadContacts()
    {
        if ($this->visible_type == 'todistribute') {
                $query = Contact::where('company_id', $this->company->id)
                ->whereNull('transferred_to');
            if (!empty($this->search)) {
                $query->where(function ($q) {
                    $q->where('name', 'like', '%' . $this->search . '%')
                    ->orWhere('phone', 'like', '%' . $this->search . '%');
                });
            }
            if ($this->tag_id) {
                $query->whereHas('tags', function ($q) {
                    $q->where('tag_id', $this->tag_id);
                });
            }
        }
        else {
            $query = Contact::where('company_id', $this->company->id)
                ->whereNotNull('transferred_to');
            if (!empty($this->search)) {
                $query->where(function ($q) {
                    $q->where('name', 'like', '%' . $this->search . '%')
                    ->orWhere('phone', 'like', '%' . $this->search . '%');
                });
            }
            if ($this->tag_id) {
                $query->whereHas('tags', function ($q) {
                    $q->where('tag_id', $this->tag_id);
                });
            }
        }

        return $query->orderBy('last_reply_at', 'DESC')->paginate(10);
    }

    public function mount()
    {
        $this->users = $this->company->users;
    }

    public function selectAllContacts()
    {
        $this->selected_contacts = Contact::where('company_id', $this->company->id)
            ->whereNull('transferred_to')
            ->pluck('id')
            ->toArray();
    }

    public function deselectAllContacts()
    {
        $this->selected_contacts = [];
    }

    public function distributeLeads()
    {
        $this->validate();

        Contact::whereIn('id', $this->selected_contacts)
            ->update(['transferred_to' => $this->selected_user_id]);

        $this->reset('selected_user_id', 'selected_contacts');
        $this->dispatch('distributeLeadsSuccess');

    }

    public function render()
    {
        return view('livewire.ia.leads-distribution.select-atendance', [
            'contacts' => $this->loadContacts(),
            'total' => Contact::where('company_id', $this->company->id)->whereNull('transferred_to')->count(),
            'tags' => $this->tags = Tag::where('company_id', $this->company->id)->get()
        ]);
    }
}