<div x-data="{ tab: 'geral' }">
    <div wire:ignore.self class="modal fade" id="modalCreateLostReason" role="dialog" style="background-color: rgba(0, 0, 0, 0.5);">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header flex-column align-items-start">
                    <h2 class="modal-title">Novo Produto</h2>
                    <button type="button" onclick="cleanInputs()" class="btn-close" id="create-close-lost-reason" data-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div x-show="tab === 'geral'">
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Descrição</label>
                                <input type="text" wire:model="description" class="form-control @error('description') is-invalid @enderror" id="description-input">
                                @error('description') <span class="text-danger small">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal" onclick="cleanInputs()">Cancelar</button>
                    <button type="button" class="btn btn-primary" wire:click="save">Salvar</button>
                </div>
            </div>
        </div>
    </div>
</div>

@script
<script>
    window.cleanInputs = function() {
        let descriptionInput = document.getElementById('description-input');

        descriptionInput.value = '';
    }

    $wire.on('lostReasonCreated', () => {
        Swal.fire({
            title: 'Sucesso!',
            text: "Motivo cadastrado com sucesso!",
            icon: 'success',
            confirmButtonColor: '#3085d6',
            confirmButtonText: 'Ok',
        });

        $('#create-close-lost-reason').click();
    });
</script>
@endscript
