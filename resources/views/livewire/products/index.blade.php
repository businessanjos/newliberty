<div>
    <div class="row">
        <div class="col-md-12 d-flex justify-content-between">
            <h1>Produtos</h1>
        </div>

        <div class="col-md-6 d-flex justify-content-between mt-3 mb-3">
            <input
                class="form-control"
                wire:model.live="search"
                type="search"
                placeholder="Pesquisar pelo nome do produto...">
        </div>

        <div class="col-md-6 d-flex justify-content-end mt-3 mb-3">
            <button
               data-toggle="modal"
               data-target="#modalCreateProduct"
               class="btn btn-icon btn-primary btn-wave"
               title="Cadastrar Produto">
                + Novo Produto
            </button>
        </div>
    </div>

    <ul class="nav nav-tabs mb-4">
        <li class="nav-item">
            <button
                class="nav-link {{ $activeTab === 'ativos' ? 'active fw-bold' : '' }}"
                wire:click="setTab('ativos')"
                type="button">
                Ativos
            </button>
        </li>
        <li class="nav-item">
            <button
                class="nav-link {{ $activeTab === 'inativos' ? 'active fw-bold' : '' }}"
                wire:click="setTab('inativos')"
                type="button">
                Inativos
            </button>
        </li>
    </ul>

    <div class="table-responsive">
        <table class="table align-items-center">
            <thead>
                <tr>
                    <th scope="col">Produto</th>
                    <th scope="col">Preço</th>
                    <th scope="col">Status</th>
                    <th scope="col">Data de Cadastro</th>
                    <th class="text-center" scope="col">Ações</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($products as $index => $product)
                    <tr wire:key="product-{{ $product->id }}">
                        <td class="d-flex align-items-center">
                            <div>
                                <div class="fw-semibold">{{ $product->name }}</div>
                                <small class="text-muted">ID: {{ $product->id }}</small>
                            </div>
                        </td>
                        <td>
                            <strong>R$ {{ number_format($product->price / 100, 2, ',', '.') }}</strong>
                        </td>
                        <td>
                            @if($product->active)
                                <span class="badge bg-success-transparent text-success">Ativo</span>
                            @else
                                <span class="badge bg-danger-transparent text-danger">Inativo</span>
                            @endif
                        </td>
                        <td>{{ $product->created_at->format('d/m/Y H:i') }}</td>
                        <td class="text-center">
                            <div class="hstack gap-2 justify-content-center">
                                <button
                                    type="button"
                                    class="btn btn-sm btn-outline-primary"
                                    wire:click="$dispatch('openEditProductModal', { id: {{ $product->id }} })"
                                    data-toggle="modal"
                                    data-target="#modalEditProduct">
                                    <i class="fa-solid fa-pen"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted">
                            Nenhum produto {{ $activeTab }} encontrado
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-4 d-flex flex-column flex-md-row align-items-center justify-content-between">
            <div class="d-flex align-items-center mb-3 mb-md-0">
                <label class="me-2 mb-0 text-muted">Exibir:</label>
                <select wire:model.live="perPage" class="form-select form-select-sm w-auto">
                    <option value="10">10</option>
                    <option value="25">25</option>
                    <option value="50">50</option>
                </select>
            </div>

            <div>
                {{ $products->links(data: ['scrollTo' => false]) }}
            </div>
        </div>
    </div>

    <livewire:products.create />
    <livewire:products.edit />
</div>
@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('livewire:init', function () {
            $(document).on('click', '.btn-delete-product', function () {
                const id = $(this).data('id');
                Swal.fire({
                    title: 'Remover Produto?',
                    text: "Esta ação não pode ser desfeita.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Sim, excluir',
                    cancelButtonText: 'Cancelar'
                }).then((result) => {
                    if (result.isConfirmed) {
                        @this.dispatch('deleteProduct', { id: id });
                    }
                });
            });
        });
    </script>
@endpush
