<?php

namespace App\Livewire\Contacts;

use App\Models\Negotiation;
use App\Models\Contact;
use App\Models\KanbanColumn;
use App\Services\Pipedrive\PipedriveService;
use Livewire\Component;
use Livewire\Attributes\Reactive;
use Livewire\Attributes\On;

class NegotiationList extends Component
{
    #[Reactive]
    public $contact;

    protected $listeners = ['refreshNegotiations' => '$refresh'];

    public function mount($contact)
    {
        $this->contact = $contact;
    }

    #[On('negotiation-created')]
    #[On('negotiation-updated')]
    public function refreshList()
    {
    }

    public function updateStage($id, $newId)
    {
        if (!$newId) return;

        Negotiation::where('id', $id)->update([
            'kanban_column_id' => $newId
        ]);

        $negotiation = Negotiation::find($id);
        if (!is_null($negotiation->pipedrive_deal_id)) {
            $pipedrive = new PipedriveService($negotiation->company);
            $stageId = KanbanColumn::find($newId)->stage_pipedrive;
            $pipedrive->updateDeal($negotiation->pipedrive_deal_id, [
                'stage_id' => $stageId,
            ]);
        }

    }

    public function render()
    {
        $contactId = is_object($this->contact) ? $this->contact->id : $this->contact;

        $negotiations = [];

        if ($contactId) {
            $negotiations = Negotiation::with(['products', 'user'])
                ->where('contact_id', $contactId)
                ->latest()
                ->get();
        }

        $negotiations->each(function ($neg) {
            $neg->available_stages = collect();

            if ($neg->kanban_column_type === 'App\Models\KanbanList') {
                $neg->available_stages = \App\Models\KanbanList::all();
            }
            elseif ($neg->kanban_column_type === 'App\Models\KanbanColumn' && $neg->kanban_column) {
                $kanbanId = $neg->kanban_id;
                $neg->available_stages = \App\Models\KanbanColumn::where('kanban_board_id', $kanbanId)
                    ->orderBy('order')
                    ->get();
            }
        });

        return view('livewire.contacts.negotiation-list', [
            'negotiations' => $negotiations
        ]);
    }
}
