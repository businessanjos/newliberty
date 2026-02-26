<?php

namespace App\Livewire\Contacts;

use App\Models\Contact;
use App\Models\ContactNotes;
use Livewire\Attributes\On;
use Livewire\Attributes\Reactive;
use Livewire\Component;

class CreateContactNotes extends Component
{
    #[Reactive]
    public ?Contact $contact = null;

    public $notes;

    #[On('openModalNotes')]
    public function openModal() {
        $this->dispatch('trigger-show-modal-contact-notes');
    }

    public function store() {
        $this->validate([
            'notes' => 'required|min:5'
        ], [
            'notes.required' => 'O campo notas é obrigatório',
            'notes.min' => 'O mínimo é de 5 caracteres para o campo notas'
        ]);

        try {
            ContactNotes::create([
                'contact_id' => $this->contact->id,
                'notes' => trim($this->notes)
            ]);

            $this->dispatch('closeModalCreateContactNotes');

            $this->dispatch('refreshTimeline');

            $this->dispatch('swal:toast', [
                'title' => 'Nota criada com sucesso!',
                'icon'  => 'success',
            ]);

            $this->reset(['notes']);
        } catch (\Throwable $th) {
            $this->dispatch('swal:toast', [
                'title' => 'Erro ao criar nota',
                'icon'  => 'error',
            ]);
        }
    }

    public function resetFields() {
        $this->reset(['notes']);
    }

    public function render()
    {
        return view('livewire.contacts.create-contact-notes');
    }
}
