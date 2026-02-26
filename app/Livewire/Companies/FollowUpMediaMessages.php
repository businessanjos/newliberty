<?php

namespace App\Livewire\Companies;

use Livewire\Attributes\Isolate;
use Livewire\Component;
use Modules\Contacts\Models\Contact;

#[Isolate]
class FollowUpMediaMessages extends Component
{
    public $leadsFollowUp = 0;
    public $validContacts = [];

    public function placeholder()
    {
        return view('placeholders.companies.follow-up-media-messages');
    }

    public function mount()
    {
        $companyId = session('company_id');
        $contacts = Contact::where('company_id', $companyId)->get();

        foreach ($contacts as $contact) {
            if (
                $contact->company_id == $companyId &&
                $contact->resolved_chat == 0 &&
                $contact->active_followup == 1 &&
                $contact->has_chat == 1 &&
                $contact->user_id === null &&
                $contact->company &&
                $contact->company->currentPlan &&
                $contact->company->currentPlan->has_follow_up &&
                $contact->company->followUpRule &&
                $this->hasFollowUpToday($contact)
            ) {
                $this->leadsFollowUp++;
                $this->validContacts[] = $contact;
            }
        }
        
    }

    public function render()
    {
        return view('livewire.companies.follow-up-media-messages', [
            'validContacts' => $this->validContacts
        ]);

        
    }

    private function getWeekday($date)
    {
        // Retorna o índice do dia da semana (0 = Domingo, 6 = Sábado)
        return date('w', strtotime($date));
    }

    private function hasFollowUpToday($contact)
    {
        $weekday = $this->getWeekday(date('Y-m-d'));
        $currentTime = date('H:i');

        $followUpRule = $contact->company->followUpRule ?? null;

        if (!$followUpRule || !$followUpRule->followUpDays) {
            return false;
        }

        foreach ($followUpRule->followUpDays as $day) {
            if (
                $day->index == $weekday &&
                $day->start <= $currentTime &&
                $day->end >= $currentTime
            ) {
                return true;
            }
        }

        return false;
    }
}
