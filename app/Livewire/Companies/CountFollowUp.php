<?php

namespace App\Livewire\Companies;

use App\Models\Company;
use Livewire\Component;
use Modules\Contacts\Models\Contact;

class CountFollowUp extends Component
{

    public $totalFollowUp;

    public function placeholder()
    {
        return view('placeholders.companies.count-follow-up');
    }

    public function mount()
    {
        $companyId = session('company_id');

        $this->totalFollowUp = Contact::where('company_id', $companyId)
        ->where('active_followup', 1)
        ->where('resolved_chat', 0)
        ->whereNull('user_id')
        ->count();
    }

    public function render()
    {
        return view('livewire.companies.count-follow-up');
    }
}
