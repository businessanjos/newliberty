<?php

namespace App\Livewire\Contacts;

use App\Models\CustomField;
use App\Models\ContactCustomFieldValue;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;

class ShowCustomFields extends Component
{
    public $contact_id;
    public $newFieldsValues = [];

    public function mount($contactId) {
        $this->contact_id = $contactId;
    }

    #[Computed]
    public function responseFields() {
        return ContactCustomFieldValue::with('customField')
            ->where('contact_id', $this->contact_id)
            ->get();
    }

    #[Computed]
    public function notResponseFields() {
        $idsIgnorar = array_merge(
            $this->responseFields->pluck('custom_field_id')->toArray(),
            array_keys($this->newFieldsValues)
        );

        return CustomField::where('company_id', session('company_id'))
            ->whereNotIn('id', $idsIgnorar)
            ->get();
    }

    public function addNewField($fieldId) {
        if ($fieldId) {
            $this->newFieldsValues[$fieldId] = '';
        }
    }

    public function saveNewFields() {
        foreach ($this->newFieldsValues as $fieldId => $value) {
            if (!empty($value)) {
                ContactCustomFieldValue::create([
                    'contact_id' => $this->contact_id,
                    'custom_field_id' => $fieldId,
                    'value' => $value
                ]);
            }
        }

        $this->newFieldsValues = [];
        if(session('company_id') == 359) {
            $this->dispatch('refreshTimeline')->to(Timeline::class);
        }
    }

    public function deleteCustomFieldToContact($custom_field_id, $contact_id) {
        try {
            ContactCustomFieldValue::where('custom_field_id', $custom_field_id)
                ->where('contact_id', $contact_id)
                ->delete();

            $this->dispatch('swal',
                title: 'Sucesso!',
                text: 'Campo deletado com sucesso!',
                icon: 'success'
            );

            if(session('company_id') == 359) {
                $this->dispatch('refreshTimeline')->to(Timeline::class);
            }
        } catch (\Throwable $th) {
            $this->dispatch('swal',
                title: 'Erro',
                text: 'Houve um erro ao deletar o campo',
                icon: 'error'
            );
        }
    }

    public function updateCustomField($responseFieldId, $value) {
        try {
            ContactCustomFieldValue::where('id', $responseFieldId)
                ->update([
                    'value' => $value
                ]);

            $this->dispatch('swal',
                title: 'Sucesso!',
                text: 'Campo atualizado com sucesso!',
                icon: 'success'
            );
        } catch (\Throwable $th) {
            $this->dispatch('swal',
                title: 'Erro',
                text: 'Houve um erro ao atualizar o campo',
                icon: 'error'
            );
        }
    }
}
