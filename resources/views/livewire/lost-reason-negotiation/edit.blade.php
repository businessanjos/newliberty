<div x-data="{ tab: 'geral' }">
    <div
        wire:ignore.self
        class="modal fade"
        role="dialog"
        style="background-color: rgba(0, 0, 0, 0.5);"
        id="modalEditLostReason">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header flex-column align-items-start">
                    <h2 class="modal-title">Editar Motivo de perca</h2>
                    <button type="button" class="btn-close" id="edit-close-lost-reason" data-dismiss="modal"></button>
                    <p><small>Atualize as informações do motivo selecionado</small></p>
                </div>

                <div class="modal-body">
                    <div x-show="tab === 'geral'">
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Descrição</label>
                                <input type="text" wire:model="description" class="form-control @error('description') is-invalid @enderror" id="edit-description-input" autocomplete="off">
                                @error('description') <span class="text-danger small">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" wire:click="update">Salvar Alterações</button>
                </div>
            </div>
        </div>
    </div>
</div>

@script
<script>
    $wire.on('showEditLostReasonSuccessMessage', () => {
        Swal.fire({
            title: 'Sucesso!',
            text: "Motivo atualizado com sucesso!",
            icon: 'success',
            confirmButtonColor: '#3085d6',
            confirmButtonText: 'Ok',
        })
        $('#edit-close-lost-reason').click()
    })
</script>
@endscript
