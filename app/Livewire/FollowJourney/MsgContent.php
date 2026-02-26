<?php

namespace App\Livewire\FollowJourney;

use App\Models\TemplatesEvo;
use App\Models\TemplatesMeta;
use App\Models\TemplateChannel;
use App\Models\FollowUpMessage;

use Illuminate\Support\Facades\DB;

use App\Enums\TemplateChannelsEnum;

use Livewire\Component;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Reactive;
use Livewire\Attributes\Modelable;

class MsgContent extends Component
{
    #[Reactive]
    public FollowUpMessage $message;

    #[Modelable]
    public $followMessage;

    public $channels;
    public $channel_id;

    #[Computed]
    public function templates()
    {
        if($this->channel_id == TemplateChannelsEnum::WHATSAPP_OFICIAL->value){
            return TemplatesMeta::with('templateType')
                        ->select('id', 'description', 'company_id', DB::raw(TemplateChannelsEnum::WHATSAPP_OFICIAL->value." as type"))
                        ->where('company_id', session('company_id'))
                        ->orderBy('id', 'DESC')
                        ->get();
        }

        if($this->channel_id == TemplateChannelsEnum::WHATSAPP_EVOLUTION->value){
            return TemplatesEvo::with('templateType')
                        ->select('id', 'description', 'company_id', DB::raw(TemplateChannelsEnum::WHATSAPP_EVOLUTION->value." as type"))
                        ->where('company_id', session('company_id'))
                        ->orderBy('id', 'DESC')
                        ->get();
        }

        return [];
    }

    public function deleteMessage()
    {
        $this->message->delete();
        $this->followMessage = null;
    }

    public function mount()
    {
        $this->channels = TemplateChannel::all();

        if(!is_null($this->message->templates_evo_id))
        {
            $this->channel_id = TemplateChannelsEnum::WHATSAPP_EVOLUTION->value;
        }

        if(!is_null($this->message->templates_meta_id))
        {
            $this->channel_id = TemplateChannelsEnum::WHATSAPP_OFICIAL->value;
        }

    }

    public function render()
    {
        return view('livewire.follow-journey.msg-content');
    }
}
