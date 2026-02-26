<?php

namespace App\Jobs\Campaign;

use App\Enums\CampaignStatusEnum;
use App\Models\Campaign;
use Illuminate\Bus\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\Middleware\WithoutOverlapping;

class ScheduleMessagesCampaign implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $companyId;
    public $campaignId;

    public function __construct($campaignId, $companyId)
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

        $this->companyId = $companyId;
        $this->campaignId = $campaignId;
    }

    public function middleware()
    {
        return [
            (new WithoutOverlapping($this->companyId))->releaseAfter(1)
        ];
    }

    public function handle(): void
    {
        Log::channel('queue-schedule-campaign-success')->info('Campanha '.$this->campaignId.' iniciando job.');
        try {
            $campaign = Campaign::find($this->campaignId);
            $contactsId = $campaign->contacts()->wherePivotNotIn('status', CampaignStatusEnum::finalizedStatus())->select('contacts.id')->distinct('contacts.phone')->pluck('contacts.id')->toArray();
            foreach ($contactsId as $contatcId) {
                try {
                    SendMessageCampaign::dispatch($contatcId, $campaign->id);
                    Log::channel('queue-schedule-campaign-success')->info('Campanha '.$this->campaignId.' mensagem agendada com sucesso para o contato '. $contatcId);
                } catch (\Throwable $th) {
                    Log::channel('queue-schedule-campaign-error')->warning('Campanha '.$this->campaignId.' teve um erro ao agendar as mensagens do contato '. $contatcId .'.' .$th->getTraceAsString());
                }
            }
            Log::channel('queue-schedule-campaign-success')->info('Campanha '.$this->campaignId.' finalizando job.');
        } catch (\Throwable $th) {
            Log::channel('queue-schedule-campaign-error')->warning('Campanha '.$this->campaignId.' teve um erro ao agendar as mensagens dos contatos. '.$th->getTraceAsString());
        }
    }

}
