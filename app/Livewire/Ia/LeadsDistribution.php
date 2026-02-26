<?php

namespace App\Livewire\Ia;

use App\Models\Company;
use Livewire\Component;
use Livewire\WithPagination;

class LeadsDistribution extends Component
{  
    use WithPagination;
    protected string $paginationTheme = 'bootstrap';

    public Company $company;
    public $distribution_type; 

    public function mount()
    {
        $this->company = Company::find(session('company_id'));
        $this->distribution_type = $this->company->leads_distribution ? 'automatic' : 'manual';
    }

    // Função para ativar a distribuição automatica
    public function distributeLeadsAutomatic(){
        $this->company->leads_distribution = true;
        $this->company->save();
        session()->flash('success', 'Ativado Distribuição Automatica!');
    }

    public function render()
    {
        return view('livewire.ia.leads-distribution');
    }
}
