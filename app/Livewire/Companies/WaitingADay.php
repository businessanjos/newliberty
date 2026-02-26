<?php

namespace App\Livewire\Companies;

use Livewire\Component;
use Modules\Contacts\Models\Contact;

class WaitingADay extends Component
{

    public $waitingCount24;

    public function placeholder()
    {
        return view('placeholders.companies.waiting-a-day');
    }

    public function mount()
    {
        $companyId = session('company_id');

        $contacts24 = Contact::where('company_id', $companyId)
                ->where('resolved_chat', 0)
                ->where('active_followup', 1)
                ->whereHas('messages', function ($query) {
                    $query->where('is_message_by_contact', 0)
                        ->groupBy('contact_id')
                        ->havingRaw('DATEDIFF(now(), max(created_at)) > 0');
                })
                ->count();

        $this->waitingCount24 = $contacts24 > 0 ? $contacts24 : null;
    }

    public function render()
    {
        return view('livewire.companies.waiting-a-day');
    }
}
