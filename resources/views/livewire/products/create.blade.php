<div x-data="{ tab: 'geral' }">
    <div wire:ignore.self class="modal fade" id="modalCreateProduct" role="dialog" style="background-color: rgba(0, 0, 0, 0.5);">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header flex-column align-items-start">
                    <h2 class="modal-title">Novo Produto</h2>
                    <button type="button" class="btn-close" id="close-modal-product" data-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div x-show="tab === 'geral'">
                        <div class="row">
                            <div class="col-md-8 mb-3">
                                <label class="form-label">Nome do Produto</label>
                                <input type="text" wire:model="name" class="form-control @error('name') is-invalid @enderror" placeholder="Ex: Limpeza de pele" id="name-input">
                                @error('name') <span class="text-danger small">{{ $message }}</span> @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label">Preço (R$)</label>
                                <input type="text" step="0.01" wire:model="price" class="form-control @error('price') is-invalid @enderror" placeholder="0,00" onkeyup="formatarMoeda(this)" id="price-input" autocomplete="off">
                                @error('price') <span class="text-danger small">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal" onclick="cleanInputs()">Cancelar</button>
                    <button type="button" class="btn btn-primary" wire:click="save">Salvar Produto</button>
                </div>
            </div>
        </div>
    </div>
</div>

@script
<script>
    window.cleanInputs = function() {
        let nameInput = document.getElementById('name-input');
        let priceInput = document.getElementById('price-input');

        nameInput.value = '';
        priceInput.value = '';
    }

    window.formatarMoeda = function(input) {
        let valor = input.value.replace(/\D/g, "");

        if (valor === "") {
            input.value = "";
            return;
        }

        valor = (valor / 100).toFixed(2) + "";
        valor = valor.replace(".", ",");
        valor = valor.replace(/(\d)(\d{3})(\d{3}),/g, "$1.$2.$3,");
        valor = valor.replace(/(\d)(\d{3}),/g, "$1.$2,");

        input.value = valor;

        input.dispatchEvent(new Event('input'));
    }

    $wire.on('productCreated', () => {
        Swal.fire('Sucesso!', 'Produto cadastrado com sucesso.', 'success');
        $('#close-modal-product').click();
    });
</script>
@endscript
