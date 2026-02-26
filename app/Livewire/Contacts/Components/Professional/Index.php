<?php

namespace App\Livewire\Contacts\Components\Professional;

use Livewire\Component;
use Livewire\Attributes\Modelable;

class Index extends Component
{
    #[Modelable]
    public $professional;

    public function render()
    {
        return view('livewire.contacts.components.professional.index');
    }
}
