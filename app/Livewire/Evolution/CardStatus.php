<?php

namespace App\Livewire\Evolution;

use Livewire\Component;

class CardStatus extends Component
{
    public $company;

    protected $listeners = [
        'atualizaStatus' => '$refresh'
    ];

    public function render()
    {
        return view('livewire.evolution.card-status');
    }
}
