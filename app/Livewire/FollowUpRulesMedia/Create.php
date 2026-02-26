<?php

namespace App\Livewire\FollowUpRulesMedia;

use App\Models\Company;
use App\Models\FollowUpByTags;
use App\Models\FollowUpMessage;
use App\Models\FollowUpRule;
use App\Models\Tag;
use App\Models\UploadMedia;
use Carbon\CarbonInterval;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\On;
use Livewire\Component;

class Create extends Component
{
    public $medias;
    public $tags;
    public $time = '12:00';
    public $quantity_days;
    public $edit_time = '12:00';
    public $edit_quantity_days;
    public $followUpRuleId;
    public $media_id;
    public $itemId;
    public $tag_id = [];
    public $edit_tag_id = [];

    public $editItemId;

    protected $listeners = [
        'update',
        'delete',
    ];

    public function mount()
    {
        $medias = UploadMedia::where('company_id', auth()->user()->company_id)->get();
        $tags = Tag::where('company_id', auth()->user()->company_id)->get();
        $this->medias = $medias;
        $this->tags = $tags;
        $this->edit_time = '00:00';

        $company = Company::find(session('company_id'));
        $followUpRule = FollowUpRule::where('company_id', $company->id)->first();
        $this->followUpRuleId = $followUpRule->id ?? null;
    }

    public function save()
    {

        if (is_null($this->quantity_days) && $this->time == '00:00') {
            throw ValidationException::withMessages(['error' => 'Informe dias ou tempo da mensagem']);
        }

        if (is_null($this->media_id)) {
            throw ValidationException::withMessages(['error' => 'Selecione uma mensagem']);
        }

        $minutesDays = $this->quantity_days * 24 * 60;
        $interval = CarbonInterval::createFromFormat('H:i', $this->time);
        $minutes = $interval->totalMinutes + $minutesDays;

        try {
             
            $followUpMessage = FollowUpMessage::create([
                'follow_up_rule_id' => $this->followUpRuleId,
                'time' => $minutes,
                'media_id' => $this->media_id
            ]);

            foreach ((array) $this->tag_id as $tagId) {
                FollowUpByTags::create([
                    'follow_up_messages_id' => $followUpMessage->id,
                    'tag_id' => $tagId
                ]);
            }

            redirect()->route('ai-training.index')->with('success', 'Mensagem adicionada com sucesso!');
            Log::channel('followup_message')->info('Mensagem adicionada com sucesso!' . json_encode($followUpMessage));
        } catch (\Throwable $th) {
            Log::channel('followup_message')->warning('Erro ao adicionar a mensagem -> ' . $th->getMessage());
        }
    }

    #[On('update')]
    public function update($id)
    {
        $followUpMedia = FollowUpMessage::where('id', $id)->first();

        $minutesDays = $this->edit_quantity_days * 24 * 60;
        $interval = CarbonInterval::createFromFormat('H:i', $this->edit_time);
        $minutes = $interval->totalMinutes + $minutesDays;
                                                                                                                                                                                                                                                      
        if ($minutes > 0) {
            $followUpMedia->update([
                'time' => $minutes,
            ]);
        }   

        $followUpMedia->tags()->sync($this->edit_tag_id);                                                                                                                                                                                                    

        $this->edit_time = '00:00';
    }

    #[On('delete')]
    public function delete()
    {
        $followUpMedia = FollowUpMessage::where('id', $this->itemId)->first();

        if ($followUpMedia) {
            $followUpMedia->delete();

            return redirect()->route('ai-training.index')->with('success', 'Mensagem excluida com sucesso!');
        }
    }

    public function render()
    {
        $mediasRule = FollowUpMessage::where('follow_up_rule_id', $this->followUpRuleId)
        ->whereNull('journey_id')
            ->orderBy('time', 'asc')
            ->get();

        return view('livewire.follow-up-rules-media.create', compact('mediasRule'));
    }
}
