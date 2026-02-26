<?php

namespace App\Livewire\Contacts;

use App\Models\CustomField;
use App\Services\Contacts\ManageCustomFieldsService;
use Livewire\Attributes\Validate;
use Livewire\Component;

class ManageCustomFields extends Component
{   
    #[Validate([
        'label' => 'required|string|min:3|max:255',
        'type' => 'required|in:text,textarea,number,date,select',
        'optionsString' => 'required_if:type,select|string',
    ])]
    public $label = '';
    public $type = 'text'; 
    public $optionsString = ''; 

    public $customFields = [];

    public $fieldTypes = [
        'text' => 'Texto Curto',
        'textarea' => 'Texto Longo',
        'number' => 'Número',
        'date' => 'Data',
        'select' => 'Seleção (Dropdown)',
    ];

    public function mount()
    {
        $this->loadCustomFields();
    }

    public function loadCustomFields()
    {
        $this->customFields = CustomField::where('company_id', session('company_id'))->orderBy('label')->get();
    }

    public function resetForm()
    {
        $this->label = '';
        $this->type = 'text';
        $this->optionsString = '';
    }

    public function save()
    {
        $this->validate();

        $data = $this->customFieldsData();

        if ($this->type === 'select') {
            
            $options = array_filter(array_map('trim', explode("\n", $this->optionsString)));

            if (empty($options)) {
                $this->addError('optionsString', 'Você deve fornecer pelo menos uma opção válida.');
                return;
            }

            $data['options'] = $options; 
        }

        (new ManageCustomFieldsService)->saveCustomFields($data);

        $this->loadCustomFields();

        session()->flash('message', 'Campo personalizado criado com sucesso.');
    }

    public function customFieldsData()
    {
        return [
            'label' => $this->label,
            'type' => $this->type,
            'options' => $this->optionsString, 
            'company_id' => session('company_id'),
        ];
    }

    public function render()
    {
        return view('livewire.contacts.manage-custom-fields');
    }
}