<?php

namespace App\Livewire\Ia;

use App\Models\Company;
use Livewire\Component;

class CampaignStatus extends Component
{

    public $assistant_status_campaign;
    public function updateAssistantStatusCampaign($statusCampaign)
    {
        return Company::find(session('company_id'))->update(['campaign_module' => $statusCampaign]);
    }

    public function mount()
    {
        $this->assistant_status_campaign = Company::find(session('company_id'))->campaign_module;
    }

    public function render()
    {
        return view('livewire.ia.campaign-status');
    }
}
