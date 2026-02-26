<?php

namespace App\Livewire\Templates\Buttons;

use Livewire\Component;
use Livewire\Attributes\Modelable;
use App\Enums\TemplateButtonsTypesEnum;

class Button extends Component
{
    #[Modelable]
    public $button;
    public $index;
    public $types;

    public function mount()
    {
        $this->types = TemplateButtonsTypesEnum::cases();
    }

    public function render()
    {
        return view('livewire.templates.buttons.button');
    }
}
