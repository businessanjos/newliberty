<div>
    <div
        wire:ignore.self
        class="modal fade"
        role="dialog"
        id="modalNewContactNote"
        tabindex="-1"
        aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-secondary">

                <div class="modal-header border-secondary flex-column align-items-start">
                    <div class="d-flex align-items-center w-100 justify-content-between">
                        <div class="d-flex align-items-center">
                            <div class="p-2 rounded me-2">
                                <i class="bi bi-journal-text" style="color: #d3b06f; font-size: 1.2rem;"></i>
                            </div>
                            <h4 class="modal-title mb-0 fw-bold">Criar Nova nota</h4>
                        </div>
                        <button type="button" class="btn-close btn-close-white btn-close-modal-create-contact-notes" data-bs-dismiss="modal" aria-label="Close" wire:click="resetFields"></button>
                    </div>

                    @if($contact)
                        <p class="mb-0 mt-2 text-muted small">
                            Adicione uma nova nota para <strong>{{ $contact->name }}</strong>
                        </p>
                    @endif
                </div>

                <div class="modal-body py-4">
                    <div class="col-12 mb-0">
                        <label class="form-label small text-uppercase fw-bold text-muted">Notas:</label>
                        <textarea
                            wire:model="notes"
                            class="form-control border-secondary"
                            rows="4"
                            placeholder="Digite suas anotações aqui..."></textarea>
                        @error('notes') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="modal-footer border-secondary">
                    <button type="button" class="btn btn-outline-light px-4" data-bs-dismiss="modal" wire:click="resetFields">
                        Cancelar
                    </button>
                    <button type="button" class="btn btn-primary px-4" wire:click="store" style="background-color: #d3b06f; border-color: #d3b06f; color: #000; font-weight: bold;">
                        <i class="bi bi-journal-text me-2"></i> Criar Nota
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

@script
<script>
    $wire.on('trigger-show-modal-contact-notes', () => {
        const element = document.getElementById('modalNewContactNote');

        let myModal = bootstrap.Modal.getInstance(element);
        if (!myModal) {
            myModal = new bootstrap.Modal(element);
        }
        myModal.show();
    });

    $wire.on('closeModalCreateContactNotes', () => {
        const element = document.getElementById('modalNewContactNote');
        const myModal = bootstrap.Modal.getInstance(element);

        if (myModal) {
            myModal.hide();
        } else {
            document.getElementById('btn-close-modal-create-contact-notes').click();
        }
    });
</script>
@endscript
