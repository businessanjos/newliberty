<?php

namespace App\Console\Commands;

use App\Models\Campaign;
use Illuminate\Console\Command;
use App\Enums\CampaignStatusEnum;
use Illuminate\Support\Facades\Log;
use App\Jobs\Campaign\ScheduleMessagesCampaign;

class ScheduleCampaign extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'schedule:campaigns';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Rotina para procurar e startar todas as campanhas agendadas para a data da execução da rotina';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        try {
            $campaigns = Campaign::select('id', 'company_id')->where('status', CampaignStatusEnum::SCHEDULED)->where('start', '<', now())->get();
            $successCampaigns = [];
            foreach ($campaigns as $campaign) {
                try {
                    ScheduleMessagesCampaign::dispatch($campaign->id, $campaign->company_id);
                    $successCampaigns[] = $campaign->id;
                    Log::channel('cron-schedule-campaign-success')->info('Campanha '.$campaign->id.' agendada com sucesso');
                } catch (\Throwable $th) {
                    Log::channel('cron-schedule-campaign-error')->warning('Campanha '.$campaign->id.' teve um erro ao ser agendada. '.$th->getMessage(). "\n" .$th->getTraceAsString());
                }
            }
            Campaign::whereIn('id', $successCampaigns)->update(['status' => CampaignStatusEnum::PROCESSING]);
        } catch (\Throwable $th) {
            Log::channel('cron-schedule-campaign-error')->warning('Houve um erro grave ao rodar a cron de agendar campanhas. '.$th->getTraceAsString());
        }
    }
}
