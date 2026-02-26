<div
    x-data="{ open: @entangle('showModal') }"
    x-cloak
    @keydown.escape.window="open = false">

    <template x-if="open">
        <div
            class="modal fade show d-block"
            tabindex="-1"
            role="dialog"
            style="background-color: rgba(0, 0, 0, 0.5);"
            x-on:click.self="open = false"
            x-transition>
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title">Cadastrar Etapa: {{ $nameKanbanBoard }}</h5>
                        <button type="button" class="btn-close btn-close-white" @click="open = false"></button>
                    </div>

                    <div class="modal-body">
                        <form wire:submit.prevent="save">
                            <div class="mb-3">
                                <label class="form-label">Descrição</label>
                                <input type="text" wire:model="description" class="form-control">
                                @error('description') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Instruções</label>
                                <textarea wire:model="instructions" class="form-control" rows="3" placeholder="Ex: mover o lead para esta etapa quando ele enviar entre uma e quatro mensagens."></textarea>
                                @error('instructions') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Cor</label>
                                <input type="color" wire:model="color" class="form-control form-control-color">
                                @error('color') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Ordem</label>
                                <input type="number" wire:model="order" class="form-control">
                                @error('order') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>

                            <div class="form-check mb-3">
                                <input class="form-check-input" type="checkbox" wire:model="is_conversion" id="conversionCheck">
                                <label class="form-check-label" for="conversionCheck">É coluna de conversão?</label>
                            </div>
                        </form>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" @click="open = false">Cancelar</button>
                        <button type="button" class="btn btn-primary" wire:click="save">Salvar</button>
                    </div>
                </div>
            </div>
        </div>
    </template>
</div>
