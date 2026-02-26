<?php

namespace App\Livewire\Templates\Buttons;

use Livewire\Component;
use Livewire\Attributes\Modelable;

class Index extends Component
{
    #[Modelable]
    public $buttons;

    public $btn_type = 0;

    public function addButton($btn_type)
    {

        if(sizeof($this->buttons) >= 3){
            return;
        }

        $this->buttons[] = ['type' => $btn_type, 'text' => 'Resposta ao clicar', 'url' => ''];

        $this->btn_type = 0;
    }

    public function removeButton($index)
    {
        unset($this->buttons[$index]);
        $this->buttons = array_values($this->buttons);
    }

    public function render()
    {
        return view('livewire.templates.buttons.index');
    }
}
