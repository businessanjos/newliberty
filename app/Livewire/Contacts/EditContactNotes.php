<?php

namespace App\Livewire\Contacts;

use App\Models\ContactNotes;
use Livewire\Attributes\On;
use Livewire\Component;

class EditContactNotes extends Component
{
    public $notes;
    public $note_id;

    #[On('openEditContactNotesModal')]
    public function openModal($note) {
        $this->note_id = $note['id'];
        $this->notes = $note['note'];

        $this->dispatch('trigger-show-modal-edit-contact-notes');
    }

    public function edit() {
        $this->validate([
            'notes' => 'required|min:5'
        ], [
            'notes.required' => 'O campo notas é obrigatório',
            'notes.min' => 'O mínimo é de 5 caracteres para o campo notas'
        ]);

        try {
            ContactNotes::where('id', $this->note_id)->update(['notes' => trim($this->notes)]);

            $this->dispatch('closeModalEditContactNotes');

            $this->dispatch('refreshTimeline');

            $this->dispatch('swal:toast', [
                'title' => 'Nota editada com sucesso!',
                'icon'  => 'success',
            ]);

            $this->reset(['notes']);
        } catch (\Throwable $th) {
            $this->dispatch('swal:toast', [
                'title' => 'Erro ao editar nota',
                'icon'  => 'error',
            ]);
        }
    }

    public function resetFields() {
        $this->reset(['notes']);
    }

    public function render()
    {
        return view('livewire.contacts.edit-contact-notes');
    }
}
