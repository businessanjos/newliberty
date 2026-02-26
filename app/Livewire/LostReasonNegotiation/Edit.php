<?php

namespace App\Livewire\LostReasonNegotiation;

use Livewire\Component;
use App\Models\LostReasonNegotiation;
use Livewire\Attributes\On;

class Edit extends Component
{
    public $lostReasonId;
    public $description;

    #[On('openEditLostReasonModal')]
    public function loadLostReason($id)
    {
        $this->lostReasonId = $id;
        $reason = LostReasonNegotiation::findOrFail($id);
        $this->description = $reason->description;

        $this->resetValidation();
    }

    public function update()
    {
        $this->validate([
            'description' => 'required|min:3|max:255',
        ]);

        $reason = LostReasonNegotiation::findOrFail($this->lostReasonId);

        $reason->update([
            'description' => $this->description,
        ]);

        $this->dispatch('lostReasonUpdated');

        $this->dispatch('showEditLostReasonSuccessMessage');
    }

    public function render()
    {
        return view('livewire.lost-reason-negotiation.edit');
    }
}
