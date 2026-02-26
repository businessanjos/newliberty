<div>
    @teleport('body')
    <div wire:key="modal-lost-negotiation-wrapper">
        <div
            wire:ignore.self
            class="modal fade"
            id="modalMarkAsLostNegotiation"
            tabindex="-1"
            role="dialog"
            aria-hidden="true"
            {{-- style="z-index: 1100; background-color: rgba(0, 0, 0, 0.5);" --}}
        >
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content bg-dark text-white border-secondary shadow-lg">

                    <div class="modal-header border-secondary flex-column align-items-start">
                        <div class="d-flex align-items-center w-100 justify-content-between">
                            <div class="d-flex align-items-center">
                                <div class="p-2 rounded me-2" style="background: rgba(231, 76, 60, 0.1);">
                                    <i class="fa-solid fa-circle-xmark" style="color: #e74c3c; font-size: 1.2rem;"></i>
                                </div>
                                <h4 class="modal-title mb-0 fw-bold">Marcar como Perdido</h4>
                            </div>
                            <button
                                type="button"
                                id="btn-close-lost-negotiation"
                                class="btn-close btn-close-white"
                                data-bs-dismiss="modal"
                                aria-label="Close">
                            </button>
                        </div>
                        <p class="mb-0 mt-2 text-muted small">
                            Diga-nos por que esta negociação não foi concretizada.
                        </p>
                    </div>

                    <div class="modal-body p-4">
                        <div class="row">
                            {{-- Motivo da Perda (Select vindo do Banco) --}}
                            <div class="col-12 mb-3">
                                <label class="form-label small text-uppercase fw-bold text-muted">Motivo da Perda *</label>
                                <select wire:model="lost_reason_id" class="form-select bg-dark border-secondary text-white py-2">
                                    <option value="">Selecione um motivo...</option>
                                    @foreach($lostReasons as $reason)
                                        <option value="{{ $reason->id }}">{{ $reason->description }}</option>
                                    @endforeach
                                </select>
                                @error('lost_reason_id') <span class="text-danger small">{{ $message }}</span> @enderror
                            </div>

                            {{-- Observações Adicionais --}}
                            <div class="col-12 mb-3">
                                <label class="form-label small text-uppercase fw-bold text-muted">Observações da Perda</label>
                                <textarea
                                    wire:model="lost_notes"
                                    class="form-control bg-dark border-secondary text-white"
                                    rows="4"
                                    placeholder="Detalhes adicionais sobre o motivo da perda..."></textarea>
                                @error('lost_notes') <span class="text-danger small">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer border-secondary">
                        <button
                            type="button"
                            class="btn btn-outline-light px-4"
                            data-bs-dismiss="modal"
                        >
                            Cancelar
                        </button>
                        <button
                            type="button"
                            class="btn btn-danger px-4 fw-bold"
                            wire:click="confirmLost"
                            style="background-color: #e74c3c; border-color: #e74c3c;"
                        >
                            <i class="fa-solid fa-thumbs-down me-2"></i> Confirmar Perda
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endteleport
</div>

@script
<script>
    $wire.on('openMarkAsLostModal', () => {
        const element = document.getElementById('modalMarkAsLostNegotiation');
        let myModal = bootstrap.Modal.getInstance(element);
        if (!myModal) {
            myModal = new bootstrap.Modal(element);
        }
        myModal.show();
    });

    $wire.on('closeModalNegotiationLost', () => {
        const element = document.getElementById('modalMarkAsLostNegotiation');
        const modalInstance = bootstrap.Modal.getInstance(element);

        if (modalInstance) {
            modalInstance.hide();
        } else {
            document.getElementById('btn-close-lost-negotiation').click();
        }
    });
</script>
@endscript
