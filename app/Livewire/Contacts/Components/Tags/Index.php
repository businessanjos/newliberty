<?php

namespace App\Livewire\Contacts\Components\Tags;

use Livewire\Component;
use Livewire\Attributes\Modelable;

class Index extends Component
{
    #[Modelable]
    public $tags = [];

    public function render()
    {
        return view('livewire.contacts.components.tags.index');
    }
}
