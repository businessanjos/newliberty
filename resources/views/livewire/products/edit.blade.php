<div x-data="{ tab: 'geral' }">
    <div
        wire:ignore.self
        class="modal fade"
        role="dialog"
        style="background-color: rgba(0, 0, 0, 0.5);"
        id="modalEditProduct">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header flex-column align-items-start">
                    <h2 class="modal-title">Editar Produto</h2>
                    <button type="button" class="btn-close" id="edit-close-product" data-dismiss="modal"></button>
                    <p><small>Atualize as informações do produto selecionado</small></p>
                </div>

                <div class="modal-body">
                    <div x-show="tab === 'geral'">
                        <div class="row">
                            <div class="col-md-8 mb-3">
                                <label class="form-label">Nome do Produto</label>
                                <input type="text" wire:model="name" class="form-control @error('name') is-invalid @enderror" placeholder="Ex: Limpeza de pele" id="edit-name-input">
                                @error('name') <span class="text-danger small">{{ $message }}</span> @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label">Preço (R$)</label>
                                <input type="text" wire:model="price" class="form-control @error('price') is-invalid @enderror" placeholder="0,00" onkeyup="formatarMoeda(this)" id="edit-price-input" autocomplete="off">
                                @error('price') <span class="text-danger small">{{ $message }}</span> @enderror
                            </div>

                            <div class="col-md-12 mb-3">
                                <label class="form-label d-block">Status do Produto</label>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" wire:model="active" id="edit-active-input">
                                    <label class="form-check-label" for="edit-active-input">
                                        {{ $active ? 'Produto Ativo' : 'Produto Inativo' }}
                                    </label>
                                </div>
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
    window.formatarMoeda = function(input) {
        let valor = input.value.replace(/\D/g, "");
        if (valor === "") { input.value = ""; return; }
        valor = (valor / 100).toFixed(2) + "";
        valor = valor.replace(".", ",");
        valor = valor.replace(/(\d)(\d{3})(\d{3}),/g, "$1.$2.$3,");
        valor = valor.replace(/(\d)(\d{3}),/g, "$1.$2,");
        input.value = valor;
        input.dispatchEvent(new Event('input'));
    }

    $wire.on('showEditProductSuccessMessage', () => {
        Swal.fire({
            title: 'Sucesso!',
            text: "Produto atualizado com sucesso!",
            icon: 'success',
            confirmButtonColor: '#3085d6',
            confirmButtonText: 'Ok',
        })
        $('#edit-close-product').click()
    })
</script>
@endscript
