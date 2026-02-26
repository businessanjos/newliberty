<?php

namespace App\Livewire\Campaigns\Index;

use Livewire\Component;
use App\Models\Campaign;
use Livewire\WithPagination;
use App\Enums\CampaignStatusEnum;
use App\Jobs\Campaign\ScheduleMessagesCampaign;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $modalCampaign;
    public $modalCampaignId;

    public function percentMessages($campaign)
    {
        $result = 0;
        if($campaign->contacts->count() > 0){
            $result = ($campaign->contacts
                    ->whereNotIn('contact_campaign_status.status', [
                        \App\Enums\CampaignStatusEnum::SCHEDULED->value,
                        \App\Enums\CampaignStatusEnum::PROCESSING->value,
                        \App\Enums\CampaignStatusEnum::PAUSED->value
                    ])->count()
                    /$campaign->contacts->count()) * 100 ?? 0;
        }
        return number_format($result, 0);
    }

    public function countMessages($campaign)
    {
        return ($campaign->contacts
                    ->whereNotIn('contact_campaign_status.status', [
                        \App\Enums\CampaignStatusEnum::SCHEDULED->value,
                        \App\Enums\CampaignStatusEnum::PROCESSING->value,
                        \App\Enums\CampaignStatusEnum::PAUSED->value
                    ])->count() ?? 0 ) . "/". ($campaign->contacts->count() ?? 0);
    }

    public function setModalCampaign($campaignId)
    {
        $this->modalCampaign = Campaign::with(['template', 'contacts'])->find($campaignId);
    }

    public function processedMessages()
    {
        $result = 0;
        if($this->modalCampaign->contacts->count() > 0){
            $result = ($this->modalCampaign->contacts
                    ->whereNotIn('contact_campaign_status.status', [
                        \App\Enums\CampaignStatusEnum::SCHEDULED->value,
                        \App\Enums\CampaignStatusEnum::PROCESSING->value,
                        \App\Enums\CampaignStatusEnum::PAUSED->value
                    ])->count()
                    /$this->modalCampaign->contacts->count()) * 100 ?? 0;
        }
        return number_format($result, 0);
    }

    public function removeContactCampaign($campaignId, $contactId)
    {
        if($campaignId == $this->modalCampaign->id){
           $campaign = Campaign::find($campaignId);
           $campaign->contacts()->wherePivot('contact_id', $contactId)->detach();

           if($campaign->contacts()->count() == 0)
           {
                $campaign->status = CampaignStatusEnum::FINISHED;
           }
        }
    }

    public function changeStatus($campaignId, CampaignStatusEnum $status)
    {
        $campaign = Campaign::where('id', $campaignId)->where('company_id', session('company_id'))->first();

        if($status == CampaignStatusEnum::PROCESSING)
        {
            ScheduleMessagesCampaign::dispatch($campaign->id, $campaign->company_id);
        }

        if($status->isFinalized())
        {
            $campaign->end = now();
        }
        $campaign->status = $status;
        $campaign->save();
    }

    public function getCampaigns()
    {
        return Campaign::where('company_id', session('company_id'))->with(['template', 'contacts'])->orderBy('id', 'desc');
    }

    public function render()
    {
        return view('livewire.campaigns.index.index', ['campaigns' => $this->getCampaigns()->paginate(10)]);
    }
}
