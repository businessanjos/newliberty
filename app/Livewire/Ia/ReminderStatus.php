<?php

namespace App\Livewire\Ia;

use App\Models\Company;
use Livewire\Component;

class ReminderStatus extends Component
{

    public $assistant_status_reminder;

    public function updateAssistantStatusReminder($statusReminder)
    {
        return Company::find(session('company_id'))->update(['reminder_active' => $statusReminder]);
    }

    public function updatedAssistantStatusReminder($value)
    {
        $this->updateAssistantStatusReminder($value);
    }

    public function mount()
    {
        $this->assistant_status_reminder = Company::find(session('company_id'))->reminder_active;

    }

    public function render()
    {
        return view('livewire.ia.reminder-status');
    }
}
