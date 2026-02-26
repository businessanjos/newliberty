<?php

namespace App\Livewire\LostReasonNegotiation;

use App\Models\LostReasonNegotiation;
use Livewire\Component;

class Create extends Component
{
    public $description;

    protected $rules = [
        'description' => 'required|min:3|max:255',
    ];

    protected $messages = [
        'description.required' => 'A descrição é obrigatória.',
        'description.min' => 'O motivo deve ter pelo menos 3 caracteres.',
    ];

    public function save()
    {
        $this->validate();

        LostReasonNegotiation::create([
            'company_id' => session('company_id'),
            'description' => $this->description,
        ]);

        $this->reset('description');

        $this->dispatch('lostReasonUpdated');

        $this->dispatch('lostReasonCreated');
    }

    public function render()
    {
        return view('livewire.lost-reason-negotiation.create');
    }
}
