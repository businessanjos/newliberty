<?php

namespace App\Livewire\Contacts\Components\Address;

use Livewire\Component;
use Livewire\Attributes\Modelable;
use Modules\Contacts\Models\State;

class Index extends Component
{
    #[Modelable]
    public $address;
    public $states;

    public function mount()
    {
        $this->states = State::get();
    }

    public function render()
    {
        return view('livewire.contacts.components.address.index');
    }
}
