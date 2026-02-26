<?php

namespace App\Jobs\Campaign;

use App\Models\Campaign;
use App\Services\Campaign\CampaignService;
use Illuminate\Queue\Middleware\RateLimited;
use Modules\Contacts\Models\Contact;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Log;

class SendMessageCampaign implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $contactId;
    public $campaignId;

    public function __construct($contactId, $campaignId)
    {
        if(env('APP_ENV') == "local" && env('APP_DEBUG')) {
            $this->onConnection('database');
            $this->onQueue('campaign_local');
        }

        if(env('APP_ENV') == "local" && !env('APP_DEBUG')) {
            $this->onConnection('database');
            $this->onQueue('campaign_dev');
        }

        if(env('APP_ENV') == "production" && !env('APP_DEBUG')) {
            $this->onConnection('campaign-prd');
        }

        $this->contactId = $contactId;
        $this->campaignId = $campaignId;
    }

    public function middleware()
    {
        return [new RateLimited('campaign-processing')];
    }

    public function handle(): void
    {
        Log::channel('queue-send-campaign-success')->info('Campanha '.$this->campaignId. ' contato '. $this->contactId .' iniciando job.');

        $campaign = Campaign::find($this->campaignId);
        $contact = Contact::find($this->contactId);

        (new CampaignService)->sendCampaignMessage($campaign, $contact);

        Log::channel('queue-send-campaign-success')->info('Campanha '.$this->campaignId. ' contato '. $this->contactId .' finalizando job.');

    }

}
