<?php

namespace App\Livewire\Ia;

use App\Models\Company;
use Livewire\Component;

class FollowUpActive extends Component
{

    public $followup_active;
    public function updateFollowUpActive($followupActive)
    {
        return Company::find(session('company_id'))->update(['followup_active' => $followupActive]);
    }

    public function mount()
    {
        $this->followup_active = Company::find(session('company_id'))->followup_active;
    }

    public function render()
    {
        return view('livewire.ia.follow-up-active');
    }
}
