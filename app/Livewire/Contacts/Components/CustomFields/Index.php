<?php

namespace App\Livewire\Contacts\Components\CustomFields;

use Livewire\Component;
use Livewire\Attributes\Modelable;

class Index extends Component
{
    #[Modelable]
    public $customFieldValues = [];
    public $customFields = [];

    public function render()
    {
        return view('livewire.contacts.components.custom-fields.index');
    }
}
