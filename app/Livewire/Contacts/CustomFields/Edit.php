<?php

namespace App\Livewire\Contacts\CustomFields;

use App\Models\CustomField;
use App\Services\Contacts\ManageCustomFieldsService;
use Livewire\Attributes\Validate;
use Livewire\Component;

class Edit extends Component
{
    public $fieldId;
    public $label;
    public $type;
    public $optionsString;

    public $fieldTypes = [
        'text' => 'Texto Curto',
        'textarea' => 'Texto Longo',
        'number' => 'Número',
        'date' => 'Data',
        'select' => 'Seleção (Dropdown)',
    ];

    #[Validate([
        'label' => 'required|string|min:3|max:255',
        'type' => 'required|in:text,textarea,number,date,select',
        'optionsString' => 'required_if:type,select|string',
    ])]

    public function mount($id)
    {
        $field = CustomField::findOrFail($id);
        $this->fieldId = $field->id;
        $this->label = $field->label;
        $this->type = $field->type;

        if ($field->type === 'select' && !empty($field->options)) {
            if (is_array($field->options)) {
                $options = $field->options;
            } else {
                $options = json_decode($field->options, true);
            }

            $this->optionsString = is_array($options)
                ? implode("\n", $options)
                : '';
        } else {
            $this->optionsString = '';
        }
    }


    public function update()
    {
        $this->validate();

        $field = CustomField::findOrFail($this->fieldId);

        $options = null;

        if ($this->type === 'select') {
            $options = array_filter(array_map('trim', explode("\n", $this->optionsString)));
            
            if (empty($options)) {
                $this->addError('optionsString', 'Você deve fornecer pelo menos uma opção válida.');
                return;
            }
        }

        (new ManageCustomFieldsService)->updateCustomFields($field->id, [
            'label' => $this->label,
            'type' => $this->type,
            'options' => $options ? json_encode($options) : null,
        ]);

        $this->dispatch('fieldUpdated');
        session()->flash('message', 'Campo personalizado atualizado com sucesso.');
        return redirect()->route('custom-fields.manage');
    }

    public function render()
    {
        return view('livewire.contacts.custom-fields.edit');
    }
}
