<?php

namespace App\Livewire\Ia\LeadsDistribution;

use App\Models\Company;

use Livewire\Component;
use Livewire\Attributes\Modelable;
use Livewire\WithPagination;

class TypeDistribution extends Component
{
    use WithPagination;
    protected string $paginationTheme = 'bootstrap';
    
    #[Modelable]
    public $distribution_type;

    public Company $company;

    public function updatedDistributionType($value)
    {
        $this->company->leads_distribution = $value === 'automatic';
        $this->company->save();
    }

    public function render()
    {
        return view('livewire.ia.leads-distribution.type-distribution');
    }
}
