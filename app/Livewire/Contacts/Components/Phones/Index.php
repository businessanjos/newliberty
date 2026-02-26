<?php

namespace App\Livewire\Contacts\Components\Phones;

use App\Enums\ContactPhoneTypesEnum;

use Livewire\Component;
use Livewire\Attributes\Modelable;
use Livewire\Attributes\Reactive;

class Index extends Component
{
    #[Modelable]
    public $phones;
    public $types;
    #[Reactive]
    public $erros;

    public function mount()
    {
        $this->types = ContactPhoneTypesEnum::cases();
        if (!is_array($this->phones) || empty($this->phones)) {
            $this->phones = [
                [
                    'type' => ContactPhoneTypesEnum::WHATSAPP->value,
                    'phone' => ''
                ]
            ];
        }
    }

    public function addPhone()
    {
        $this->phones[] = [
            'type'  => ContactPhoneTypesEnum::WHATSAPP->value,
            'phone' => ''
        ];
    }

    public function removePhone($index)
    {
        unset($this->phones[$index]);
        $this->phones = array_values($this->phones);
    }

    public function render()
    {
        return view('livewire.contacts.components.phones.index')->withErrors(json_decode($this->erros));
    }
}
