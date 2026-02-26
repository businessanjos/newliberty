<?php

namespace App\Livewire\Contacts;

use App\Enums\IntegrationClinicaRyka;
use App\Models\Company;
use App\Models\Contact;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use App\Services\Integration\ContactIntegrationService;
use App\Services\Integration\JwtIntegrationService;
use App\Services\Plan\PlanLimitService;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $editContactId;
    public $perPage = 10;
    public $search = '';
    public $limitContact = false;

    // Propriedade para Sele,ção em Massa
    public array $selectedContacts = [];
    public $selectAll = false;
    
    #[On('contactUpdated')]
    public function updatingSearch()
    {
        $this->resetPage();
    }
    
    public function getContacts()
    {
        return Contact::where('company_id', session('company_id'))
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('name', 'like', '%' . $this->search . '%')
                    ->orWhere('phone', 'like', '%' . $this->search . '%');
                });
            });
    }

    #[On('contactUpdated')]
    public function refreshContacts()
    {
    }

    public function setEditContactId($id)
    {
        $this->editContactId = $id;
    }

    public function updatedSelectAll($value)
    {
        if ($value) {
            $this->selectedContacts = $this->getContacts()
                ->paginate($this->perPage)
                ->pluck('id')
                ->map(fn($id) => (string) $id) 
                ->toArray();
        } else {
            $this->selectedContacts = [];
        }
    }

    public function updatedSelectedContacts()
    {
        $this->selectAll = false;
    }

    public function updatingPage() 
    {
        $this->selectAll = false;
        $this->selectedContacts = [];
    }

    public function assignUserToSelected($targetUserId)
    {
        if (empty($this->selectedContacts)) {
            session()->flash('error', 'Selecione pelo menos um contato.');
            return;
        }

        try {
            $userIdToSave = $targetUserId ? $targetUserId : null;

            Contact::whereIn('id', $this->selectedContacts)
                ->where('company_id', session('company_id'))
                ->update(['user_id' => $userIdToSave, 'transferred_to' => $userIdToSave]);

            session()->flash('success', count($this->selectedContacts) . ' contatos atualizados com sucesso.');
            
            $this->reset(['selectedContacts', 'selectAll']);
            
            
        } catch (\Exception $e) {
            Log::error('Erro ao atribuir usuários em massa: ' . $e->getMessage());
            session()->flash('error', 'Erro ao atualizar os contatos.');
        }
    }

    public function deleteContact($id)
    {
        try {
            if ($id) {
                $contact = Contact::find($id);
                if (!$contact) return; 

                $companyId = session('company_id');
                if ($contact->company_id != $companyId) return;

                $company = Company::find($companyId);
                
                if($company->integration_clinica_ryka == IntegrationClinicaRyka::INTEGRATED && !is_null($contact->clinica_ryka_id)) {
                    $this->deleteContactIntegration($contact, $company);
                }
            
                $contact->delete(); 
                
                session()->flash('success', 'Contato excluído com sucesso.');
                $this->refreshContacts();
                sleep(1); 
            }
        } catch (\Throwable $th) {
            Log::error("Erro ao deletar contato: " . $th->getMessage());
            session()->flash('error', 'Erro ao excluir o contato.');
        }
    }

    public function deleteContactIntegration(Contact $contact, Company $company) {
        try {
            $contactName = $contact->name;
            $contactClinicaRykaId = $contact->clinica_ryka_id;
            $jwtToken = (new JwtIntegrationService)->generateJwtTokenIntegration($company);
            (new ContactIntegrationService)->deleteContactIntegration($contactClinicaRykaId, $jwtToken);
            Log::channel('integration-clinica-ryka')->info("Contato $contactName deletado com sucesso na integração!");
        } catch(\Throwable $th) {
            Log::channel('integration-clinica-ryka')->warning("Erro ao deletar contato $contactName na integração!");
        }
    }
    
    public function render()
    {
        $contacts = $this->getContacts()->paginate($this->perPage);
        $company = Company::find(session('company_id'));
        $users = User::where('company_id', $company->id)->get();
    
        $this->limitContact = PlanLimitService::getUsage('contacts');

        return view('livewire.contacts.index', ['contacts' => $contacts, 'users' => $users]);
    }
}