<?php

namespace App\Jobs\FollowJourney;

use App\Enums\TemplateChannelsEnum;

use App\Models\TemplatesEvo;
use App\Models\TemplatesMeta;
use App\Services\Meta\TemplateEvoService;
use App\Services\Meta\TemplateService;
use Modules\Contacts\Models\Contact;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendTemplateMessage implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $type;
    public $contactId;
    public $templateId;
    public $followUpId;

    public function __construct($contactId, $templateId, $followUpId, $type)
    {
        if(env('APP_ENV') == "local" && env('APP_DEBUG')) {
            $this->onConnection('database');
            $this->onQueue('journey_local');
        }

        if(env('APP_ENV') == "local" && !env('APP_DEBUG')) {
            $this->onConnection('database');
            $this->onQueue('journey_dev');
        }

        if(env('APP_ENV') == "production" && !env('APP_DEBUG')) {
            $this->onConnection('journey-prd');
        }

        $this->type = $type;
        $this->contactId = $contactId;
        $this->templateId = $templateId;
        $this->followUpId = $followUpId;
    }

    public function handle(): void
    {
        $contact = Contact::find($this->contactId);
        try {
            if($this->type == TemplateChannelsEnum::WHATSAPP_EVOLUTION->value){
                $template = TemplatesEvo::find($this->templateId);
                (new TemplateEvoService)->sendTemplateMessageToContact($template, $contact, $this->followUpId);
            }

            if($this->type == TemplateChannelsEnum::WHATSAPP_OFICIAL->value){
                $template = TemplatesMeta::find($this->templateId);
                (new TemplateService)->sendTemplateMessageToContact($template, $contact, followUpId: $this->followUpId);
            }
        } catch(\Exception $e){
        }
    }

}
