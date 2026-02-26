<?php

namespace App\Livewire\Contacts;

use App\Models\Contact;
use App\Models\ContactNotes;
use App\Models\KanbanColumn;
use App\Models\Tag;
use App\Services\IntegrationMake\IntegrationMakeService;
use Livewire\Component;
use Livewire\Attributes\On;
use Livewire\Attributes\Computed;

class Timeline extends Component
{
    public $showModal = false;
    public ?Contact $contact = null;

    public $selectedTags = [];
    public $allTags = [];
    public $customFieldsValue = [];

    public $openTagModal;

    public $note_id;

    public function mount()
    {
        $this->allTags = Tag::where('company_id', session('company_id'))->get();
    }

    #[On('refreshTimeline')]
    public function refreshTimeline()
    {
        if ($this->contact) {
            $this->contact->load(['tags', 'contactNotes', 'KanbanTasks.list', 'complements', 'emails', 'customFieldValues.customField']);
        }
    }

    #[On('openTimelineModal')]
    public function openTimelineModal($id)
    {
        $this->contact = Contact::with(['tags', 'KanbanTasks.list', 'customFieldValues.customField', 'contactNotes', 'kanbanColumns', 'complements', 'emails'])->find($id);

        if ($this->contact) {
            $this->selectedTags = $this->contact->tags->pluck('id')->toArray();
            $this->customFieldsValue = $this->contact->customFieldValues;
            $this->showModal = true;
        }
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->contact = null;
        $this->selectedTags = [];
        $this->customFieldsValue = [];
    }

    public function toggleTag($tagId)
    {
        if (!$this->contact) return;

        if (in_array($tagId, $this->selectedTags)) {
            $this->contact->tags()->detach($tagId);
            $this->selectedTags = array_values(array_diff($this->selectedTags, [$tagId]));
        } else {
            $this->contact->tags()->attach($tagId);
            $this->selectedTags[] = $tagId;
        }

    }


    #[Computed]
    public function origem()
    {
        return $this->contact?->tags->where('type', 0)->first()->name ?? '';
    }

    #[Computed]
    public function qualifiction()
    {
        return $this->contact?->tags->where('type', 6)->first()->name ?? '';
    }

    #[Computed]
    public function status()
    {
        return $this->contact?->KanbanTasks()->first()->list->title ?? '';
    }

    #[Computed]
    public function colorStatus()
    {
        $color = $this->contact?->KanbanTasks()->first()->list->color ?? 'info';
        return 'bg-' . $color;
    }

    #[Computed]
    public function comportamentos()
    {
        if (!$this->contact) {
            return collect();
        }

        $tags = $this->contact->tags()
            ->withTrashed()
            ->whereIn('type', [1, 2])
            ->get();

        $notes = $this->contact->contactNotes()->get();

        $data =  $tags->concat($notes)
            ->sortBy('timeline_date')
            ->map(function ($item) {
                $infoItem = $this->getInfoByClass(get_class($item));

                return [
                    'id'      => $item->id,
                    'type'    => $infoItem['type'],
                    'title'   => $infoItem['title'],
                    'note' => $item->notes ?? null,
                    'name' => $item->name ?? null,
                    'date'    => $item->timeline_date ? $item->timeline_date->format('d/m/Y H:i') : null,
                ];
            });

        $tag_origin = $this->contact->tags()
            ->where('tags.type', 0)
            ->first();

        $data->prepend([
            'id'    => $this->contact->id,
            'type'  => 'create-contact',
            'title' => 'Lead criado',
            'tag_origin' => $tag_origin->name ?? null,
            'date'  => $this->contact->created_at ?  $this->contact->created_at->format('d/m/Y H:i') : null
        ]);

        return $data;
    }

    public function getInfoByClass($instance) {
        switch ($instance) {
            case 'App\Models\ContactNotes':
                return [
                    'type' => 'note',
                    'isDatePivot' => false,
                    'title' => 'Nota manual adicionada'
                ];
                break;

            case 'App\Models\Tag':
                return [
                    'type' => 'tag',
                    'isDatePivot' => true,
                    'title' => 'Tag adicionada'
                ];;
                break;
        }
    }

    #[Computed]
    public function initials()
    {
        if (!$this->contact?->name) {
            return '';
        }

        $parts = explode(' ', trim($this->contact->name));
        $initials = strtoupper(substr($parts[0], 0, 1));

        if (isset($parts[1])) {
            $initials .= strtoupper(substr($parts[1], 0, 1));
        }

        return $initials;
    }

    #[Computed]
    public function leadStatus()
    {
        $score = $this->contact?->score_mosaic ?? 0;

        if ($score >= 90) {
            return ['text' => 'QUENTE, com alta probabilidade de conversão', 'class' => 'text-success'];
        }

        if ($score >= 70) {
            return ['text' => 'MORNO, com média probabilidade de conversão', 'class' => 'text-warning'];
        }

        return ['text' => 'FRIO, com baixa probabilidade de conversão', 'class' => 'text-danger'];
    }

    public function toggleTagModal($status)
    {
        $this->openTagModal = $status;
    }

    #[On('deleteContactNote')]
    public function deleteContactNote() {
        try {
            ContactNotes::find($this->note_id)->delete();

            $this->dispatch('refreshTimeline');

            $this->dispatch('swal:toast', [
                'title' => 'Nota deletada com sucesso!',
                'icon'  => 'success',
            ]);
        } catch (\Throwable $th) {
            $this->dispatch('swal:toast', [
                'title' => 'Erro ao deletar nota',
                'icon'  => 'error',
            ]);
        }
    }

    #[Computed]
    public function canGenerateContract()
    {
        if (!$this->contact) return false;

        $hasBasicInfo = !empty($this->contact->name) &&
                        !empty($this->contact->emails[0]->email ?? null) &&
                        !empty($this->contact->phone) &&
                        !empty($this->contact->complements->cpf_cnpj ?? null) &&
                        !empty($this->contact->complements->dob ?? null);

        if (!$hasBasicInfo) return false;

        $filledCustomFields = $this->contact->customFieldValues
            ->pluck('value', 'customField.label')
            ->filter()
            ->toArray();

        $requiredFields = [
            'Produto',
            'Valor da Venda',
            'Valor de Entrada (R$)',
            'Profissão',
            'Endereço',
            'Estado Civil',
            'Nacionalidade',
            'Número de Parcelas',
            'Valor da Parcela',
            'Forma de Pagamento Acordada'
        ];

        foreach ($requiredFields as $field) {
            if (!array_key_exists($field, $filledCustomFields)) {
                return false;
            }
        }

        return true;
    }

    public function generateContract() {
        $response = (new IntegrationMakeService)->getContactInformation($this->contact->id);

        $this->dispatch('swal:toast', [
            'title' => $response['title'],
            'icon'  => $response['status'],
        ]);
    }

    public function render()
    {
        return view('livewire.contacts.timeline');
    }
}
