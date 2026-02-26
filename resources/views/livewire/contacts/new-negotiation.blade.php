<div>
    <div
        wire:ignore.self
        class="modal fade"
        role="dialog"
        id="modalNewNegotiation"
        tabindex="-1"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable" style="max-height: 95vh; margin: 2.5vh auto;">
            <div class="modal-content border-secondary" style="height: 95vh;">

                <div class="modal-header border-secondary flex-column align-items-start">
                    <div class="d-flex align-items-center w-100 justify-content-between">
                        <div class="d-flex align-items-center">
                            <div class="p-2 rounded me-2">
                                <i class="bi bi-briefcase" style="color: #d3b06f; font-size: 1.2rem;"></i>
                            </div>
                            <h4 class="modal-title mb-0 fw-bold">Criar Novo Negócio</h4>
                        </div>
                        <button
                            type="button"
                            id="btn-close-new-negotiation"
                            class="btn-close btn-close-white"
                            data-bs-dismiss="modal"
                            aria-label="Close">
                        </button>
                    </div>

                    @if($contact)
                        <p class="mb-0 mt-2 text-muted small">
                            Adicione um novo negócio para {{ $contact->name }}
                        </p>
                    @endif
                </div>

                <div class="modal-body p-4">
                    <form wire:submit.prevent="store">
                        <div class="row">
                            <div class="col-12 mb-3">
                                <label class="form-label small text-uppercase fw-bold text-muted">Nome do Negócio *</label>
                                <input type="text" wire:model="title" class="form-control border-secondary py-2" placeholder="Ex: Harmonização Facial Completa">
                                @error('title') <span class="text-danger small">{{ $message }}</span> @enderror
                            </div>

                            <div class="col-md-12 mb-3">
                                <label class="form-label small text-uppercase fw-bold text-muted">Valor Estimado (R$) *</label>
                                <input type="text" wire:model="value" class="form-control border-secondary py-2" placeholder="0,00" onkeyup="formatarMoeda(this)">
                                @error('value') <span class="text-danger small">{{ $message }}</span> @enderror
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label small text-uppercase fw-bold text-muted">Pipeline *</label>
                                    <select wire:model.live="kanban_id" class="form-select form-control border-secondary py-2">
                                        <option value="" disabled selected>Selecione o Pipeline</option>
                                        <option value="default">Kanban Padrão</option>

                                        @foreach($allPipelines as $id => $data)
                                            <option value="{{ $id }}">{{ $data['name'] }}</option>
                                        @endforeach
                                    </select>
                                    @error('kanban_id') <span class="text-danger small">{{ $message }}</span> @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label small text-uppercase fw-bold text-muted">Estágio Inicial</label>
                                    <select wire:model="kanban_column_id" class="form-select form-control border-secondary py-2" {{ !$kanban_id ? 'disabled' : '' }}>
                                        <option value="">
                                            {{ $kanban_id ? 'Selecione um estágio' : 'Aguardando Pipeline...' }}
                                        </option>

                                        @foreach($this->currentStages as $stage)
                                            <option value="{{ $stage->id }}">
                                                {{ $kanban_id === 'default' ? $stage->title : $stage->title }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('kanban_column_id') <span class="text-danger small">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <div class="col-12 mb-3">
                                <label class="form-label small text-uppercase fw-bold text-muted">Responsável pela Venda *</label>
                                <div class="input-group">
                                    <select wire:model="user_id" class="form-select border-secondary py-2" placeholder="Nome do vendedor">
                                            <option value="">Selecione o responsável pela negociação</option>
                                        @foreach ($users as $user)
                                            <option value="{{ $user->id }}">{{ $user->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                @error('user_id') <span class="text-danger small">{{ $message }}</span> @enderror
                            </div>

                            <div class="col-12 mb-3">
                                <label class="form-label small text-uppercase fw-bold text-muted">Produtos/Serviços *</label>

                                <select
                                    class="form-select border-secondary py-2 mb-2"
                                    wire:change="toggleProduct($event.target.value)"
                                    onchange="setTimeout(() => this.value = '', 100)"
                                >
                                    <option value="">Selecione um produto para adicionar...</option>
                                    @foreach($this->availableProducts as $product)
                                        <option value="{{ $product->id }}">
                                            {{ $product->name }} - R$ {{ number_format($product->price / 100, 2, ',', '.') }}
                                        </option>
                                    @endforeach
                                </select>

                                <div class="d-flex flex-wrap gap-2 p-2 rounded  border {{ $errors->has('selected_products') ? 'border-danger' : 'border-secondary' }}" style="min-height: 45px;">
                                    @forelse($this->allProducts->whereIn('id', $selected_products) as $product)
                                        <div
                                            wire:key="selected-prod-{{ $product->id }}"
                                            class="badge bg-primary border-primary p-2 d-flex align-items-center"
                                            style="font-size: 0.85rem;"
                                        >
                                            <i class="fa fa-check me-2"></i>
                                            {{ $product->name }}
                                            <button
                                                type="button"
                                                wire:click="removeProduct({{ $product->id }})"
                                                class="btn-close btn-close-white ms-2"
                                                style="font-size: 0.6rem; cursor: pointer;"
                                            ></button>
                                        </div>
                                    @empty
                                        <span class="text-muted small">Nenhum produto selecionado</span>
                                    @endforelse
                                </div>

                                @error('selected_products')
                                    <span class="text-danger small d-block mt-1">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-12 mb-3">
                                <label class="form-label small text-uppercase fw-bold text-muted">Observações</label>
                                <textarea wire:model="notes" class="form-control border-secondary" rows="3" placeholder="Adicione observações sobre este negócio..."></textarea>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="modal-footer w-full">
                    <button
                        type="button"
                        class="btn btn-outline-light px-4"
                        data-bs-dismiss="modal"
                        wire:click="resetFields">
                        Cancelar
                    </button>
                    <button type="button" class="btn btn-primary px-4" wire:click="store" style="background-color: #d3b06f; border-color: #d3b06f; color: #000; font-weight: bold;">
                        <i class="bi bi-briefcase me-2"></i> Criar Negócio
                    </button>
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

    $wire.on('closeModalNewNegotiation', () => {
        const element = document.getElementById('modalNewNegotiation');
        const myModal = bootstrap.Modal.getInstance(element);

        if (myModal) {
            myModal.hide();
        } else {
            document.getElementById('btn-close-new-negotiation').click();
        }
    });

    $wire.on('trigger-show-modal-negotiation', () => {
        const element = document.getElementById('modalNewNegotiation');

        let myModal = bootstrap.Modal.getInstance(element);
        if (!myModal) {
            myModal = new bootstrap.Modal(element);
        }
        myModal.show();
    });
</script>
@endscript
