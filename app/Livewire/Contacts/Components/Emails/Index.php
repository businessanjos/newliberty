<?php

namespace App\Livewire\Contacts\Components\Emails;

use App\Enums\ContactEmailsTypesEnum;

use Livewire\Component;
use Livewire\Attributes\Modelable;

class Index extends Component
{
    #[Modelable]
    public $emails;
    public $types;

    public function mount()
    {
        $this->types = ContactEmailsTypesEnum::cases();
        if (!is_array($this->emails) || empty($this->emails)) {
            $this->emails = [
                [
                    'type' => ContactEmailsTypesEnum::WORK->value,
                    'email' => ''
                ]
            ];
        }
    }

    public function addEmail()
    {
        $this->emails[] = [
            'type'  => ContactEmailsTypesEnum::WORK->value,
            'email' => ''
        ];
    }

    public function removeEmail($index)
    {
        unset($this->emails[$index]);
        $this->emails = array_values($this->emails);
    }

    public function render()
    {
        return view('livewire.contacts.components.emails.index');
    }
}
