<?php

namespace App\Livewire\Templates\Create;

use Livewire\Component;

class Index extends Component
{
    public $buttons = [];

    public $channel_official;
    public $types;
    public $channels;
    public $categories;
    public $hasDate;

    public function mount() {
       $this->buttons = old('button', $this->buttons);
    }

    public function render()
    {
        return view('livewire.templates.create.index');
    }
}
