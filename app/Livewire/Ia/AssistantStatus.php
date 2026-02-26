<?php

namespace App\Livewire\Ia;

use App\Models\Company;
use Livewire\Component;

class AssistantStatus extends Component
{
    public $assistant_status;

    public function updateAssistantStatus($status)
    {
        return Company::find(session('company_id'))->update(['status_ia' => $status]);
    }

    public function mount()
    {
        $this->assistant_status = Company::find(session('company_id'))->status_ia;
    }

    public function render()
    {
        return view('livewire.ia.assistant-status');
    }
}
