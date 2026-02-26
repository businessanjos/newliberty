<?php

namespace App\Livewire\FollowJourney;

use App\Enums\TemplateChannelsEnum;
use App\Models\FollowUpByKanbanColumnStatus;
use App\Models\FollowUpByKanbanStatus;
use App\Models\Journey;
use App\Models\Tag;
use App\Models\FollowUpMessage;
use App\Models\FollowUpByTags;
use App\Models\FollowUpRule;
use App\Models\KanbanBoard;
use App\Models\KanbanColumn;
use App\Models\KanbanList;
use App\Models\TemplateChannel;
use App\Models\TemplatesEvo;
use App\Models\TemplatesMeta;
use App\Models\UploadMedia;
use Livewire\Attributes\Computed;
use Illuminate\Support\Facades\DB;
use Livewire\WithFileUploads;
use Illuminate\Validation\ValidationException;
use Livewire\Component;

class Create extends Component
{
    use WithFileUploads;

    public $journeyId;
    public $journeyTitle;
    public $journey;
    public $tags;

    public $kanbanList;
    public $kanbanColumnList;

    public $kanbanLists;
    public $kanbanColumnLists;
    public $globalTags = [];
    public $tagsNames;
    public $messageMedia = [];
    public $quantity_days;
    public $time = '00:00';
    public $template_id;
    public $channel_id;
    public $channels;

    public $messageDays = [];
    public $messageTimes = [];

    // Propriedades para adicionar nova mensagem a uma sequência existente
    public $addingMessageToTime = null;
    public $newMediaIdForSequence = '';

    // Propriedades para criar nova mensagem;
    public $description;
    public $media;

    public $channel_id_sequence;
    public $channel_id_message = [];

    #[Computed]
    public function templates()
    {
        if($this->channel_id == TemplateChannelsEnum::WHATSAPP_OFICIAL->value){
            return TemplatesMeta::with('templateType')
                        ->select('id', 'description', 'company_id', DB::raw(TemplateChannelsEnum::WHATSAPP_OFICIAL->value." as type"))
                        ->where('company_id', session('company_id'))
                        ->where('template_types_id', 2)
                        ->orderBy('id', 'DESC')
                        ->get();
        }

        if($this->channel_id == TemplateChannelsEnum::WHATSAPP_EVOLUTION->value){
            return TemplatesEvo::with('templateType')
                        ->select('id', 'description', 'company_id', DB::raw(TemplateChannelsEnum::WHATSAPP_EVOLUTION->value." as type"))
                        ->where('company_id', session('company_id'))
                        ->where('template_types_id', 2)
                        ->orderBy('id', 'DESC')
                        ->get();
        }

        return [];
    }

    #[Computed]
    public function templatesSequence()
    {
        if($this->channel_id_sequence == TemplateChannelsEnum::WHATSAPP_OFICIAL->value){
            return TemplatesMeta::with('templateType')
                        ->select('id', 'description', 'company_id', DB::raw(TemplateChannelsEnum::WHATSAPP_OFICIAL->value." as type"))
                        ->where('company_id', session('company_id'))
                        ->where('template_types_id', 2)
                        ->orderBy('id', 'DESC')
                        ->get();
        }

        if($this->channel_id_sequence == TemplateChannelsEnum::WHATSAPP_EVOLUTION->value){
            return TemplatesEvo::with('templateType')
                        ->select('id', 'description', 'company_id', DB::raw(TemplateChannelsEnum::WHATSAPP_EVOLUTION->value." as type"))
                        ->where('company_id', session('company_id'))
                        ->where('template_types_id', 2)
                        ->orderBy('id', 'DESC')
                        ->get();
        }

        return [];
    }

    public function templatesContentMsg($id)
    {
        if(!isset($this->channel_id_message[$id])){
            $msg = FollowUpMessage::find($id);

            if(!is_null($msg->templates_evo_id)){
                return TemplatesEvo::with('templateType')
                    ->select('id', 'description', 'company_id', DB::raw(TemplateChannelsEnum::WHATSAPP_EVOLUTION->value." as type"))
                    ->where('company_id', session('company_id'))
                    ->where('template_types_id', 2)
                    ->orderBy('id', 'DESC')
                    ->get();
            }

            if(!is_null($msg->templates_meta_id)){
                return TemplatesMeta::with('templateType')
                    ->select('id', 'description', 'company_id', DB::raw(TemplateChannelsEnum::WHATSAPP_OFICIAL->value." as type"))
                    ->where('company_id', session('company_id'))
                    ->where('template_types_id', 2)
                    ->orderBy('id', 'DESC')
                    ->get();
            }

            return [];
        }

        if($this->channel_id_message[$id] == TemplateChannelsEnum::WHATSAPP_OFICIAL->value){
            return TemplatesMeta::with('templateType')
                        ->select('id', 'description', 'company_id', DB::raw(TemplateChannelsEnum::WHATSAPP_OFICIAL->value." as type"))
                        ->where('company_id', session('company_id'))
                        ->where('template_types_id', 2)
                        ->orderBy('id', 'DESC')
                        ->get();
        }

        if($this->channel_id_message[$id] == TemplateChannelsEnum::WHATSAPP_EVOLUTION->value){
            return TemplatesEvo::with('templateType')
                        ->select('id', 'description', 'company_id', DB::raw(TemplateChannelsEnum::WHATSAPP_EVOLUTION->value." as type"))
                        ->where('company_id', session('company_id'))
                        ->where('template_types_id', 2)
                        ->orderBy('id', 'DESC')
                        ->get();
        }

        return [];
    }

    #[Computed]
    public function templatesMeta()
    {
        return TemplatesMeta::with('templateType')
                    ->select('*', DB::raw(TemplateChannelsEnum::WHATSAPP_OFICIAL->value." as type"))
                    ->where('company_id', session('company_id'))
                    ->where('template_types_id', 2)
                    ->orderBy('id', 'DESC')
                    ->get();
    }

    #[Computed]
    public function templatesEvo()
    {
        return TemplatesEvo::with('templateType')
                    ->select('*', DB::raw(TemplateChannelsEnum::WHATSAPP_EVOLUTION->value." as type"))
                    ->where('company_id', session('company_id'))
                    ->where('template_types_id', 2)
                    ->orderBy('id', 'DESC')
                    ->get();
    }

    public function mount($journeyId = null)
    {
        $this->tags = Tag::where('company_id', session('company_id'))->get();
        $this->kanbanLists = KanbanList::get();
        $kanbanBoards = KanbanBoard::where('company_id', session('company_id'))->pluck('id')->toArray();
        $this->kanbanColumnLists = KanbanColumn::whereIn('kanban_board_id', $kanbanBoards)->get();
        $this->channels = TemplateChannel::all();

        if ($journeyId) {
            $this->journey = Journey::with(['followUpMessages.media', 'followUpMessages.tags'])->findOrFail($journeyId);
            $this->journeyId = $this->journey->id;
            $this->journeyTitle = $this->journey->title;

            $firstMessage = $this->journey->followUpMessages->first();
            if ($firstMessage) {
                $this->kanbanList = optional($firstMessage->followUpByKanbanStatus)->pluck('kanban_list_id')->first();
                $this->kanbanColumnList = optional($firstMessage->followUpByKanbanColumnStatus)->pluck('kanban_column_id')->first();
                $this->globalTags = $firstMessage->tags->pluck('id')->toArray();
            }

            $this->tagsNames = Tag::whereIn('id', $this->globalTags)->pluck('name')->toArray();

            foreach ($this->journey->followUpMessages as $message) {
                $this->messageMedia[$message->id] = $this->messageMedia[$message->id] = $message->templates_evo_id ?? $message->templates_meta_id;
                $this->messageDays[$message->id]  = floor($message->time / 1440);
                $hours = floor(($message->time % 1440) / 60);
                $minutes = $message->time % 60;
                $this->messageTimes[$message->id] = sprintf('%02d:%02d', $hours, $minutes);
            }
        }
    }

    public function saveMessage()
    {
        if (empty($this->journeyTitle) && !$this->journeyId) {
            throw ValidationException::withMessages(['journeyTitle' => 'Informe o título da jornada']);
        }

        if (empty($this->channel_id)) {
            throw ValidationException::withMessages(['channel_id' => 'Selecione um canal']);
        }

        if (empty($this->template_id)) {
            throw ValidationException::withMessages(['template_id' => 'Selecione uma mensagem']);
        }

        if ((empty($this->quantity_days) || $this->quantity_days == 0) && $this->time == '00:00') {
            throw ValidationException::withMessages(['error' => 'Informe dias ou tempo da mensagem']);
        }

        if (!$this->journeyId) {
            $journey = Journey::create([
                'title' => $this->journeyTitle,
                'status' => 1,
                'company_id' => session('company_id')
            ]);
            $this->journeyId = $journey->id;
        }

        $minutesDays = ($this->quantity_days ?? 0) * 24 * 60;
        $timeParts = explode(':', $this->time);
        $minutesTime = ($timeParts[0] * 60) + ($timeParts[1] ?? 0);
        $minutes = $minutesDays + $minutesTime;

        $followUpRuleId = FollowUpRule::where('company_id', session('company_id'))->first()->id;

        $message = FollowUpMessage::create([
            'journey_id' => $this->journeyId,
            'media_id' => null,
            'templates_evo_id'  => $this->channel_id ==TemplateChannelsEnum::WHATSAPP_EVOLUTION->value ? $this->template_id : null,
            'templates_meta_id' => $this->channel_id ==TemplateChannelsEnum::WHATSAPP_OFICIAL->value ? $this->template_id : null,
            'time' => $minutes,
            'follow_up_rule_id' => $followUpRuleId
        ]);

        $this->reset(['quantity_days', 'time', 'template_id']);
        $this->journey = Journey::with(['followUpMessages.media', 'followUpMessages.tags'])->find($this->journeyId);
        $this->messageMedia[$message->id] = $message->templates_evo_id ?? $message->templates_meta_id;
    }

    public function startAddingMessageToSequence($time)
    {
        $this->addingMessageToTime = $time;
        $this->newMediaIdForSequence = '';
    }

    public function cancelAddingMessage()
    {
        $this->addingMessageToTime = null;
        $this->newMediaIdForSequence = '';
    }

    public function saveMessageToExistingSequence()
    {
        if(empty($this->newMediaIdForSequence)) {
            session()->flash('error-sequence', 'Selecione uma mensagem para adicionar.');
            return;
        }

        $followUpRuleId = FollowUpRule::where('company_id', session('company_id'))->first()->id;

        $message = FollowUpMessage::create([
            'journey_id' => $this->journeyId,
            'media_id' => null,
            'templates_evo_id'  => $this->channel_id_sequence ==TemplateChannelsEnum::WHATSAPP_EVOLUTION->value ? $this->newMediaIdForSequence : null,
            'templates_meta_id' => $this->channel_id_sequence ==TemplateChannelsEnum::WHATSAPP_OFICIAL->value ? $this->newMediaIdForSequence : null,
            'time' => $this->addingMessageToTime,
            'follow_up_rule_id' => $followUpRuleId
        ]);

        $this->messageMedia[$message->id] = $message->templates_evo_id ?? $message->templates_meta_id;
        $this->cancelAddingMessage();
        $this->journey = $this->journey->fresh(['followUpMessages.media', 'followUpMessages.tags']);
        session()->flash('message', 'Mensagem adicionada à sequência!');
    }

    public function saveJourney()
    {
        if (empty($this->journeyTitle)) {
            throw ValidationException::withMessages(['journeyTitle' => 'Informe o título da jornada']);
        }
        if (!$this->journeyId) {
            $journey = Journey::create([
                'title' => $this->journeyTitle,
                'status' => 1,
                'company_id' => session('company_id')
            ]);
            $this->journeyId = $journey->id;
        } else {
            $journey = Journey::findOrFail($this->journeyId);
            $journey->update(['title' => $this->journeyTitle]);
        }
        foreach ($journey->followUpMessages as $message) {
            FollowUpByTags::where('follow_up_messages_id', $message->id)->delete();
            FollowUpByKanbanStatus::where('follow_up_messages_id', $message->id)->delete();
            FollowUpByKanbanColumnStatus::where('follow_up_messages_id', $message->id)->delete();
            foreach ($this->globalTags as $tagId) {
                FollowUpByTags::create([
                    'follow_up_messages_id' => $message->id,
                    'tag_id' => $tagId,
                ]);
            }
            if ($this->kanbanList) {
                FollowUpByKanbanStatus::create([
                    'follow_up_messages_id' => $message->id,
                    'kanban_list_id' => $this->kanbanList,
                ]);
            }

            if ($this->kanbanColumnList) {
                FollowUpByKanbanColumnStatus::create([
                    'follow_up_messages_id' => $message->id,
                    'kanban_column_id' => $this->kanbanColumnList,
                ]);
            }

        }
        $this->journey = Journey::with(['followUpMessages.tags', 'followUpMessages.media'])->find($this->journeyId);
        session()->flash('message', 'Jornada salva com sucesso!');
        return redirect()->route('follow-up-rule.create', [
            'journeyId' => $this->journeyId,
            'tab' => 'rules_medias'
        ]);
    }

    public function updateMessageMedia($messageId, $type)
    {
        $message = FollowUpMessage::find($messageId);
        if ($message && isset($this->messageMedia[$messageId])) {
            if($type == TemplateChannelsEnum::WHATSAPP_OFICIAL->value){
                $message->templates_meta_id = $this->messageMedia[$message->id];
            }
            if($type == TemplateChannelsEnum::WHATSAPP_EVOLUTION->value){
                $message->templates_evo_id = $this->messageMedia[$message->id];
            }
            $message->save();
            $this->journey = Journey::with(['followUpMessages.tags', 'followUpMessages.media'])->find($this->journeyId);
            session()->flash('message', 'Mensagem atualizada com sucesso!');
        }
    }

    public function updateMessageTime($messageId)
    {
        $message = FollowUpMessage::find($messageId);
        if ($message) {
            $days = $this->messageDays[$messageId] ?? 0;
            $time = $this->messageTimes[$messageId] ?? '00:00';
            $timeParts = explode(':', $time);
            $hours = (int)($timeParts[0] ?? 0);
            $minutesOnly = (int)($timeParts[1] ?? 0);
            $minutes = ($days * 1440) + ($hours * 60) + $minutesOnly;
            $message->time = $minutes;
            $message->save();
            $this->journey = Journey::with(['followUpMessages.tags', 'followUpMessages.media'])->find($this->journeyId);
            session()->flash('message', 'Tempo atualizado com sucesso!');
        }
    }

    public function activeDeactiveMessage ($id)
    {
        $message = FollowUpMessage::find($id);
        if ($message) {
            $message->status = !$message->status;
            $message->save();
            $this->journey = Journey::with(['followUpMessages.tags', 'followUpMessages.media'])->find($this->journeyId);
        }
    }

    public function saveNewMessage()
    {
        if (empty($this->description) && empty($this->media)) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'description' => 'Informe a descrição ou o arquivo'
            ]);
        }

        $this->validate([
            'media' => 'nullable|file|max:10240',
        ]);

        $companyId = session('company_id');
        $name = null;
        $path = null;
        if ($this->media) {
            $file = $this->media;

            // Nome e extensão
            $originalName = $file->getClientOriginalName();
            $filename = pathinfo($originalName, PATHINFO_FILENAME);
            $extension = $file->getClientOriginalExtension();
            $name = $filename . '.' . $extension;

            if (config('settings.use_s3_as_storage', false)) {
                // Salvar no S3
                try {
                    $path = $file->storeAs(
                        'uploads/companies/' . $companyId . '/medias',
                        $name,
                        [
                            'disk' => 's3',
                            'visibility' => null
                        ]
                    );

                    $url = \Storage::disk('s3')->temporaryUrl($path, now()->addMinutes(15));
                } catch (\Exception $e) {
                    return $this->dispatchBrowserEvent('notify', [
                        'type' => 'error',
                        'message' => 'Erro ao salvar no S3: ' . $e->getMessage()
                    ]);
                }
            } else {
                // Salvar localmente
                $file->storeAs('public/archives/medias', $name);

                $url = asset('storage/archives/medias/' . $name);
            }
        }

        UploadMedia::create([
            'description' => $this->description,
            'image_name'  => $name ?? '',
            'type'        => 2,
            'media'       => $path ?? '',
            'company_id'  => $companyId,
        ]);

        $this->reset(['description', 'media']);

        $this->journey = Journey::with(['followUpMessages.tags', 'followUpMessages.media'])->find($this->journeyId);
        $this->mount();
        session()->flash('message', 'Mensagem salva com sucesso!');

        $this->dispatch('close-create-message-modal');

    }

    public function render()
    {
        $groupedMessages = collect();
        if ($this->journey) {
            // Agrupa as mensagens por tempo para exibição na view
            $groupedMessages = $this->journey->followUpMessages->sortBy('time')->groupBy('time');
        }

        return view('livewire.follow-journey.create', [
            'groupedMessages' => $groupedMessages, // Envia os grupos para a view
        ]);
    }
}
