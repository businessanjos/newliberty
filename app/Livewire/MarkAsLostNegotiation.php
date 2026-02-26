<?php

namespace App\Livewire;

use App\Models\LostReasonNegotiation;
use App\Models\Negotiation;
use App\Services\Pipedrive\PipedriveService;
use Livewire\Attributes\On;
use Livewire\Component;

class MarkAsLostNegotiation extends Component
{
    public $negotiation_id;
    public $lost_reason_id;
    public $lost_notes;

    #[On('openMarkAsLostModal')]
    public function loadNegotiation($id)
    {
        $this->negotiation_id = $id;
        $this->reset(['lost_reason_id', 'lost_notes']);
        $this->resetValidation();
        $this->dispatch('trigger-show-modal-mark-as-lost-negotiation');
    }

    public function cancel()
    {
        $this->reset();
        $this->dispatch('negotiationUpdated');
    }

    public function confirmLost()
    {
        $this->validate([
            'lost_reason_id' => 'required',
            'lost_notes' => 'nullable|max:500'
        ], [
            'lost_reason_id.required' => 'Selecione o motivo da perda.'
        ]);

        try {
            $negotiation = Negotiation::find($this->negotiation_id);

            $negotiation->update([
                'status' => 'LOST',
                'lost_reason_negotiation_id' => $this->lost_reason_id,
                'lost_notes' => trim($this->lost_notes),
            ]);

            $pipedrive = new PipedriveService($negotiation->company);
           
            // Adicionando nota no Pipedrive - perdido 
            $pipedrive->attachNotesToDeal([
                'content' => $this->lost_notes,
                'deal_id' => $negotiation->pipedrive_deal_id,
            ]);
            
            $lostReason = LostReasonNegotiation::find($this->lost_reason_id);
            
            // Atualizando status no Pipedrive - perdido
            $pipedrive->updateDeal($negotiation->pipedrive_deal_id, [
                'status' => 'lost',
                'lost_reason' => $lostReason->description
            ]);

            $this->dispatch('closeModalNegotiationLost');
            $this->dispatch('swal:toast', [
                'title' => 'Negociação marcada como perdida',
                'icon'  => 'success',
            ]);
            $this->dispatch('negotiationUpdated');
        } catch (\Throwable $th) {
            $this->dispatch('swal:toast', [
                'title' => 'Erro ao marcar negociação como perdida',
                'icon'  => 'error',
            ]);
        }
    }

    public function render()
    {
        return view('livewire.mark-as-lost-negotiation', [
            'lostReasons' => LostReasonNegotiation::where('company_id', session('company_id'))->withoutTrashed()->get()
        ]);
    }
}
