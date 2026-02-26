<?php

namespace App\Livewire\Integrations;

use App\Models\Company;
use Livewire\Component;

class Index extends Component
{
    public function render()
    {
        $company = Company::find(session('company_id'));
        return view('livewire.integrations.index',
            compact('company'));
    }
}
