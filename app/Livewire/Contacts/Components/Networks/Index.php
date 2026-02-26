<?php

namespace App\Livewire\Contacts\Components\Networks;

use App\Enums\ContactNetworkTypesEnum;
use Livewire\Component;
use Livewire\Attributes\Modelable;

class Index extends Component
{
    #[Modelable]
    public $networks;
    public $types;

    public function mount()
    {
        $this->types = ContactNetworkTypesEnum::cases();
        if (!is_array($this->networks) || empty($this->networks)) {
            $this->networks = [
                [
                    'type' => ContactNetworkTypesEnum::INSTAGRAM->value,
                    'user' => ''
                ]
            ];
        }
    }

    public function addNetwork()
    {
        $this->networks[] = [
            'type'  => ContactNetworkTypesEnum::INSTAGRAM->value,
            'user' => ''
        ];
    }

    public function removeNetwork($index)
    {
        unset($this->networks[$index]);
        $this->networks = array_values($this->networks);
    }

    public function render()
    {
        return view('livewire.contacts.components.networks.index');
    }
}
