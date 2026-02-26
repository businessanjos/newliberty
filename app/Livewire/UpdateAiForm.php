<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class UpdateAiForm extends Component
{
    public $state = [], $user;

    public function mount()
    {
        $this->user = Auth::user();
        if ($this->user->company->ai_config) {
            $this->state = json_decode($this->user->company->ai_config);
        }
    }

    public function render()
    {
        return view('livewire.update-ai-form');
    }

    public function saveAISettings()
    {
        $validate = $this->validate([
            'state.*' => 'required|gte:1'
        ], [
            'state.name_ia.*' => 'Adicione um nome para sua IA.',
            'state.link_schedule.*' => 'Adicione um link de agendamento.',
            'state.doctor.*' => 'Adicione o nome de algum doutor(a).',
            'state.methods.*' => 'Adicione os métodos que sua clínica trabalha.',
            'state.price.*' => 'Adicione o preço das suas consultas.',
            'state.treatment_price.*' => 'Adicione a média de valor dos tratamentos oferecidos.',
        ]);

        $this->user->company->forceFill([
            'ai_config' => json_encode($this->state)
        ])->save();

        $this->dispatch('saved');
    }
}
