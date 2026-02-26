<?php

namespace App\Livewire\Companies;

use App\Models\Company;
use Livewire\Attributes\Isolate;
use Livewire\Attributes\On;
use Livewire\Component;
use Modules\Contacts\Models\Contact;

#[Isolate]
class ContactsInertia extends Component
{

    public $contactsInertia;
    public $tag_id = [];

    public function placeholder()
    {
        return view('placeholders.companies.contacts-inertia');
    }

    #[On('updateFilters')]
    public function getInfos($filters) {
        $filters['filterPeriod'] = $filters['filterPeriod'] ?? 'today';

        $companyId = session('company_id');
        $this->tag_id = $filters['tag_id'] ?? [];        
        // Filtro hoje
        if (isset($filters['filterPeriod']) && $filters['filterPeriod'] == 'today') {
            $this->contactsInertia = Contact::where('company_id', $companyId)
            ->where('resolved_chat', 1)
            ->when($this->tag_id, function ($query) {
                        $query->whereHas('ContactTags', function ($q) {
                            $q->whereIn('tag_id', $this->tag_id);
                        });
                    })
            ->whereDoesntHave('appointments')
            ->whereDate('updated_at', date('Y-m-d'))->count();
            return;
        }

        // Filtro semanal 
        if (isset($filters['filterPeriod']) && $filters['filterPeriod'] == 'week') {
            $this->contactsInertia = Contact::where('company_id', $companyId)
            ->where('resolved_chat', 1)
            ->when($this->tag_id, function ($query) {
                        $query->whereHas('ContactTags', function ($q) {
                            $q->whereIn('tag_id', $this->tag_id);
                        });
                    })
            ->whereDoesntHave('appointments')
            ->whereBetween('updated_at', [now()->startOfWeek(), now()->endOfWeek()])->count();
        }

        // Filtro mes 
        if (isset($filters['filterPeriod']) && $filters['filterPeriod'] == 'month') {
            $this->contactsInertia = Contact::where('company_id', $companyId)
            ->where('resolved_chat', 1)
            ->when($this->tag_id, function ($query) {
                        $query->whereHas('ContactTags', function ($q) {
                            $q->whereIn('tag_id', $this->tag_id);
                        });
                    })
            ->whereDoesntHave('appointments')
            ->whereBetween('updated_at', [now()->startOfMonth(), now()->endOfMonth()])->count();
        }

        // Filtro trimestre
        if (isset($filters['filterPeriod']) && $filters['filterPeriod'] == 'quarter') {
            $this->contactsInertia = Contact::where('company_id', $companyId)
            ->where('resolved_chat', 1)
            ->when($this->tag_id, function ($query) {
                        $query->whereHas('ContactTags', function ($q) {
                            $q->whereIn('tag_id', $this->tag_id);
                        });
                    })
            ->whereDoesntHave('appointments')
            ->whereBetween('updated_at', [now()->startOfQuarter(), now()->endOfQuarter()])->count();
        }

        // Filtro ano 
        if (isset($filters['filterPeriod']) && $filters['filterPeriod'] == 'year') {
            $this->contactsInertia = Contact::where('company_id', $companyId)
            ->where('resolved_chat', 1)
            ->when($this->tag_id, function ($query) {
                        $query->whereHas('ContactTags', function ($q) {
                            $q->whereIn('tag_id', $this->tag_id);
                        });
                    })
            ->whereDoesntHave('appointments')
            ->whereBetween('updated_at', [now()->startOfYear(), now()->endOfYear()])->count();
        }

        // Sem Filtro 
        if (empty($filters['filterPeriod'])) {
            $this->contactsInertia = Contact::where('company_id', $companyId)
            ->where('resolved_chat', 1)
            ->when($this->tag_id, function ($query) {
                        $query->whereHas('ContactTags', function ($q) {
                            $q->whereIn('tag_id', $this->tag_id);
                        });
                    })
            ->whereDoesntHave('appointments')->count();
        }
        
    }

    public function mount()
    {
        $this->getInfos([]);
    }

    public function render()
    {
        return view('livewire.companies.contacts-inertia');
    }
}
