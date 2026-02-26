<?php

namespace App\Livewire\Companies;

use Livewire\Attributes\Isolate;
use Livewire\Attributes\On;
use Livewire\Component;
use Modules\Contacts\Models\Contact;

#[Isolate]
class LeadsFollowUp extends Component
{
    public $totalFollowUp;
    public $rateTotalLeads;
    public $tag_id = [ ];

    /**
     * Loads the leads follow-up placeholder view.
     *
     * @return \Illuminate\View\View
     */

    public function placeholder()
    {
        return view('placeholders.companies.leads-follow-up');
    }

    #[On('updateFilters')]
    public function getInfos($filters) {
        $filters['filterPeriod'] = $filters['filterPeriod'] ?? 'today';

        $companyId = session('company_id');
        $this->tag_id = $filters['tag_id'] ?? [];
        // Filtro hoje
        if (isset($filters['filterPeriod']) && $filters['filterPeriod'] == 'today') {
            if (isset($filters['filterPeriod']) && $filters['filterPeriod'] == 'today') {
                $this->totalFollowUp = Contact::where('company_id', $companyId)
                ->where('active_followup', 1)
                ->where('resolved_chat', 0)
                ->whereNull('user_id')
                    ->when($this->tag_id, function ($query) {
                        $query->whereHas('ContactTags', function ($q) {
                            $q->whereIn('tag_id', $this->tag_id);
                        });
                    })
                    ->whereDate('updated_at', date('Y-m-d'))
                    ->count();

                $countContacts = Contact::where('company_id', $companyId)
                ->when($this->tag_id, function ($query) {
                    $query->whereHas('ContactTags', function ($q) {
                        $q->whereIn('tag_id', $this->tag_id);
                    });
                })
                ->whereDate('updated_at', date('Y-m-d'))
                ->count();

                $this->rateTotalLeads = ($countContacts > 0 && $this->totalFollowUp > 0)
                ? round(($this->totalFollowUp / $countContacts) * 100, 0)
                : 0;

            }
        }

        // Filtro semanal 
        if (isset($filters['filterPeriod']) && $filters['filterPeriod'] == 'week') {
                $this->totalFollowUp = Contact::where('company_id', $companyId)
                ->where('active_followup', 1)
                ->where('resolved_chat', 0)
                ->whereNull('user_id')
                    ->when($this->tag_id, function ($query) {
                        $query->whereHas('ContactTags', function ($q) {
                             $q->whereIn('tag_id', $this->tag_id);
                        });
                    })
                ->whereBetween('updated_at', [now()->startOfWeek(), now()->endOfWeek()])->count();

                $countContacts = Contact::where('company_id', $companyId)
                ->when($this->tag_id, function ($query) {
                    $query->whereHas('ContactTags', function ($q) {
                         $q->whereIn('tag_id', $this->tag_id);
                    });
                })
                ->whereBetween('updated_at', [now()->startOfWeek(), now()->endOfWeek()])->count();

                $this->rateTotalLeads = ($countContacts > 0 && $this->totalFollowUp > 0)
                ? round(($this->totalFollowUp / $countContacts) * 100, 0)
                : 0;
        }

        // Filtro mes 
        if (isset($filters['filterPeriod']) && $filters['filterPeriod'] == 'month') {
            $this->totalFollowUp = Contact::where('company_id', $companyId)
                ->where('active_followup', 1)
                ->where('resolved_chat', 0)
                ->whereNull('user_id')
                    ->when($this->tag_id, function ($query) {
                        $query->whereHas('ContactTags', function ($q) {
                             $q->whereIn('tag_id', $this->tag_id);
                        });
                    })
            ->whereBetween('updated_at', [now()->startOfMonth(), now()->endOfMonth()])->count();

            $countContacts = Contact::where('company_id', $companyId)
            ->when($this->tag_id, function ($query) {
                $query->whereHas('ContactTags', function ($q) {
                     $q->whereIn('tag_id', $this->tag_id);
                });
            })
            ->whereBetween('updated_at', [now()->startOfMonth(), now()->endOfMonth()])->count();

            $this->rateTotalLeads = ($countContacts > 0 && $this->totalFollowUp > 0)
            ? round(($this->totalFollowUp / $countContacts) * 100, 0)
            : 0;
        }

        // Filtro trimestre
        if (isset($filters['filterPeriod']) && $filters['filterPeriod'] == 'quarter') {
           $this->totalFollowUp = Contact::where('company_id', $companyId)
                ->where('active_followup', 1)
                ->where('resolved_chat', 0)
                ->whereNull('user_id')
                    ->when($this->tag_id, function ($query) {
                        $query->whereHas('ContactTags', function ($q) {
                             $q->whereIn('tag_id', $this->tag_id);
                        });
                    })
            ->whereBetween('updated_at', [now()->startOfMonth(), now()->endOfMonth()])->count();

            $countContacts = Contact::where('company_id', $companyId)
            ->when($this->tag_id, function ($query) {
                $query->whereHas('ContactTags', function ($q) {
                     $q->whereIn('tag_id', $this->tag_id);
                });
            })
            ->whereBetween('updated_at', [now()->startOfQuarter(), now()->endOfQuarter()])->count();

            $this->rateTotalLeads = ($countContacts > 0 && $this->totalFollowUp > 0)
            ? round(($this->totalFollowUp / $countContacts) * 100, 0)
            : 0;
        }

        // Filtro ano 
        if (isset($filters['filterPeriod']) && $filters['filterPeriod'] == 'year') {
            $this->totalFollowUp = Contact::where('company_id', $companyId)
                ->where('active_followup', 1)
                ->where('resolved_chat', 0)
                ->whereNull('user_id')
                    ->when($this->tag_id, function ($query) {
                        $query->whereHas('ContactTags', function ($q) {
                            $q->whereIn('tag_id', $this->tag_id);
                        });
                    })
            ->whereBetween('updated_at', [now()->startOfYear(), now()->endOfYear()])->count();

            $countContacts = Contact::where('company_id', $companyId)
            ->when($this->tag_id, function ($query) {
                $query->whereHas('ContactTags', function ($q) {
                    $q->whereIn('tag_id', $this->tag_id);
                });
            })
            ->whereBetween('updated_at', [now()->startOfYear(), now()->endOfYear()])->count();

            $this->rateTotalLeads = ($countContacts > 0 && $this->totalFollowUp > 0)
            ? round(($this->totalFollowUp / $countContacts) * 100, 0)
            : 0;
        }

        // Sem Filtro 
        if (empty($filters['filterPeriod'])) {
            $this->totalFollowUp = Contact::where('company_id', $companyId)
                ->where('active_followup', 1)
                ->where('resolved_chat', 0)
                ->whereNull('user_id')
                    ->when($this->tag_id, function ($query) {
                        $query->whereHas('ContactTags', function ($q) {
                            $q->whereIn('tag_id', $this->tag_id);
                        });
                    })
            ->count();

            $countContacts = Contact::where('company_id', $companyId)
            ->when($this->tag_id, function ($query) {
                $query->whereHas('ContactTags', function ($q) {
                    $q->whereIn('tag_id', $this->tag_id);
                });
            })
            ->count();

            $this->rateTotalLeads = ($countContacts > 0 && $this->totalFollowUp > 0)
            ? round(($this->totalFollowUp / $countContacts) * 100, 0)
            : 0;
        }
        
    }

    public function mount()
    {
        $this->getInfos([]);
    }

    public function render()
    {
        return view('livewire.companies.leads-follow-up', [
            'totalFollowUp' => $this->totalFollowUp,
            'rateTotalLeads' => $this->rateTotalLeads
        ]);
    }
}
