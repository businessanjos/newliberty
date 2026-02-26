<?php

namespace App\Livewire\Contacts\CustomFields;

use App\Services\Contacts\ManageCustomFieldsService;
use Livewire\Attributes\Validate;
use Livewire\Component;

class Create extends Component
{
    #[Validate('required|string|min:3|max:255')]
    public $label = '';

    #[Validate('required|in:text,textarea,number,date,select')]
    public $type = 'text';

    #[Validate('required_if:type,select|string')]
    public $optionsString = '';
    
    public const FIELD_TYPES = [
        'text' => 'Texto Curto',
        'textarea' => 'Texto Longo',
        'number' => 'Número',
        'date' => 'Data',
        'select' => 'Seleção (Dropdown)',
    ];

    public $fieldTypes = self::FIELD_TYPES;

    
    public function resetForm(): void
    {
        $this->label = '';
        $this->type = 'text';
        $this->optionsString = '';
        $this->resetValidation(); 
    }

    
    public function save()
    {
        $this->validate();

        $options = null;

        if ($this->type === 'select') {
            $options = array_filter(array_map('trim', explode("\n", $this->optionsString)));

            if (empty($options)) {
                $this->addError('optionsString', 'Você deve fornecer pelo menos uma opção válida.');
                return;
            }
        }

        (new ManageCustomFieldsService)->saveCustomFields([
            'label' => $this->label,
            'type' => $this->type,
            'options' => $options ?: null,
            'company_id' => session('company_id'),
        ]);

        $this->resetForm();

        $this->dispatch('fieldUpdated');
        session()->flash('message', 'Campo personalizado criado com sucesso.');

        return redirect(route('custom-fields.manage')); 
    }

    public function render()
    {
        return view('livewire.contacts.custom-fields.create');
    }
}