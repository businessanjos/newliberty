<div>
    <div class="row">
        <div class="col-md-12 d-flex justify-content-between">
            <h1>Solicitar Transferência de Leads</h1>
        </div>

        <div class="col-md-6 d-flex justify-content-between mt-3 mb-3">
            <input
                class="form-control"
                wire:model.live="search"
                type="search"
                placeholder="Pesquisar pelo nome ou telefone...">
        </div>

    </div>

    <div class="table-responsive">
        <table class="table align-items-center">
            <thead>
                <tr>
                    <th scope="col">Contato</th>
                    <th scope="col">Data de Cadastro</th>
                    <th class="text-center" scope="col">Ações</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($contacts as $index => $contact)
                    <tr wire:key="product-{{ $contact->id }}">
                        <td class="d-flex align-items-center">
                            <div>
                                <div class="fw-semibold">{{ $contact->name }}</div>
                                <small class="text-muted"> {{ telefone($contact->phone)  }}</small>
                            </div>
                        </td>
                        
                        <td>{{ $contact->created_at ? $contact->created_at->format('d/m/Y H:i') : '-' }}</td>
                        <td class="text-center">
                            @if (!$contact->transferred_to && !$contact->requestTransfer)
                                <div class="hstack gap-2 justify-content-center">
                                <button data-id="{{ $contact->id }}" wire:click="$dispatch('confirm-transfer', { id: {{ $contact->id }} })"
                                    class="btn btn-sm btn-warning text-white btn-transfer-item"
                                    title="Solicitar transferencia" data-bs-toggle="tooltip">
                                    <i class="fa-solid fa-arrow-right" title="Solicitar transferencia"></i>
                                </button>
                            </div>
                            @endif
                            <span>
                                @if ($contact->requestTransfer && $contact->requestTransfer->count() > 0)
                                    <div class="hstack gap-2 justify-content-center">
                                        <span>Transferência Solicitada</span>
                                    </div>
                                @endif
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">Nenhum registro encontrado.</td>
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
                {{ $contacts->links(data: ['scrollTo' => false]) }}
            </div>
        </div>
    </div>

</div>
@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('livewire:init', function () {
            $(document).on('click', '.btn-transfer-item', function () {
                const id = $(this).data('id');
                Swal.fire({
                    title: 'Solicitar transferência de lead?',
                    text: "Esta ação não pode ser desfeita.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Sim',
                    cancelButtonText: 'Cancelar'
                }).then((result) => {
                    if (result.isConfirmed) {
                        @this.dispatch('request_transfer', { id: id });
                    }
                });
            });
        });
    </script>
@endpush
