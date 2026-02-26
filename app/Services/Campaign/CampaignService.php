<?php

namespace App\Services\Campaign;

use App\Models\Campaign;
use App\Enums\CampaignStatusEnum;
use Illuminate\Support\Facades\DB;
use Modules\Contacts\Models\Contact;
use App\Services\Meta\TemplateService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class CampaignService
{
    public $maxContactsPerCampaign = 100;
    public $maxContactsPerDay = 200;

    public function validateLimitCampaign($date, $companyId, $contacts)
    {
        $numContacts = sizeof($contacts);

        if($numContacts > $this->maxContactsPerCampaign) {
            throw new \Exception('Limite máximo de contatos por campanha ultrapassado');
        }

        $start = Carbon::parse($date)->startOfDay();
        $end = Carbon::parse($date)->endOfDay();

        $numScheduledContacts = Campaign::where('company_id', $companyId)->whereBetween('start', [$start, $end])->count();

        $totalContacts = $numContacts + $numScheduledContacts;

        if($totalContacts > $this->maxContactsPerDay){
            throw new \Exception('Limite máximo de contatos por dia de campanha ultrapassado');
        }

        return true;
    }

    public function createCampaign($campaignData)
    {
        try {
            DB::beginTransaction();

            $this->validateLimitCampaign($campaignData['start'], $campaignData['company_id'], $campaignData['contacts']);

            $campaign = Campaign::create([
                'description' => $campaignData['description'],
                'template_meta_id' => $campaignData['channel'] == 'oficial' ? $campaignData['template_meta_id'] : null,
                'template_evo_id' => $campaignData['channel'] == 'web' ? $campaignData['template_evo_id'] : null,
                'start' => $campaignData['start'],
                'user_id' => $campaignData['user_id'],
                'company_id' => $campaignData['company_id'],
                'status' => CampaignStatusEnum::SCHEDULED
            ]);

            $campaign->contacts()->attach($campaignData['contacts'], ['status' => CampaignStatusEnum::SCHEDULED]);

            DB::commit();

            return ['status' => true, 'campaign' => $campaign];
        } catch (\Throwable $th) {
            DB::rollBack();
            return ['status' => false, 'campaign' => null];
        }
    }

    public function validateContact(Campaign $campaign, Contact $contact)
    {
        return $campaign->contacts()->where('contacts.id', $contact->id)->wherePivotNotIn('status', CampaignStatusEnum::finalizedStatus())->exists();
    }

    public function endCampaign(Campaign $campaign)
    {
        return $campaign->contacts()->wherePivotIn('status', CampaignStatusEnum::finalizedStatus())->count() == $campaign->contacts()->count();
    }

    public function sendCampaignMessage(Campaign $campaign, Contact $contact)
    {   
        $campaign->refresh()->load(['template', 'template_evo']);

        $template = $campaign->template;
        $templateEvo = $campaign->template_evo;
        try {
            if($this->validateContact($campaign, $contact)){
                $campaign->contacts()->wherePivot('contact_id', $contact->id)->update(['updated_at' => now(), 'status' => CampaignStatusEnum::PROCESSING]);
                if($campaign->status == CampaignStatusEnum::PROCESSING->value){
                    if ($campaign->template_meta_id) {
                        (new TemplateService)->sendTemplateMessageToContact($template, $contact, $campaign->id);
                        $campaign->contacts()->wherePivot('contact_id', $contact->id)->update(['updated_at' => now(), 'status' => CampaignStatusEnum::FINISHED]);    
                    }

                    if ($campaign->template_evo_id && $templateEvo) {
                        (new TemplateService)->sendTemplateEvoMessageToContact(
                            $templateEvo,
                            $contact,
                            $campaign->id
                        );
                        $campaign->contacts()->wherePivot('contact_id', $contact->id)->update(['updated_at' => now(), 'status' => CampaignStatusEnum::FINISHED]);    
                    } else {
                         Log::channel('queue-send-campaign-error')->info('Template Evo não encontrado para a campanha '.$campaign->id);
                    }
                    
                }

                if($campaign->status == CampaignStatusEnum::PAUSED->value){
                    $campaign->contacts()->wherePivot('contact_id', $contact->id)->update(['updated_at' => now(), 'status' => CampaignStatusEnum::PAUSED]);
                }

                if($campaign->status == CampaignStatusEnum::CANCELED->value){
                    $campaign->contacts()->wherePivot('contact_id', $contact->id)->update(['updated_at' => now(), 'status' => CampaignStatusEnum::CANCELED]);
                }

                if($campaign->status == CampaignStatusEnum::STOPPED->value){
                    $campaign->contacts()->wherePivot('contact_id', $contact->id)->update(['updated_at' => now(), 'status' => CampaignStatusEnum::STOPPED]);
                }
            }
        } catch (\Throwable $th) {
            $campaign->contacts()->wherePivot('contact_id', $contact->id)->update(['updated_at' => now(), 'status' => CampaignStatusEnum::FAILED]);
            Log::channel('queue-send-campaign-error')->info('Campanha '.$campaign->id. ' contato '. $contact->id .' erro ao enviar mensagem. '.$th->getMessage(). ' '.$th->getTraceAsString());
        }

        if($this->endCampaign($campaign)){
            $campaign->update(['status' => CampaignStatusEnum::FINISHED, 'end' => now()]);
        }

        return true;
    }
}
