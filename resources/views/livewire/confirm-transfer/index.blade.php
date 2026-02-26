<div>
    <div class="row">
        <div class="col-md-12 d-flex justify-content-between">
            <h1>Confirmar Transferência de Leads</h1>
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
                    <th>Solicitação</th>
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
                        <td>{{ $contact->requestTransfer ? $contact->requestTransfer->user->name : '-' }}</td>
                        <td class="text-center align-middle">
                            @if ($contact->requestTransfer && $contact->requestTransfer->count() > 0)
                                <div class="hstack gap-2 justify-content-center">
                                    <button
                                        data-id="{{ $contact->id }}"
                                        wire:click="$dispatch('confirm-transfer', { id: {{ $contact->id }} })"
                                        class="btn btn-sm btn-success text-white"
                                        title="Confirmar transferência"
                                        data-bs-toggle="tooltip"
                                    >
                                        <i class="fa-solid fa-check"></i>
                                    </button>

                                    <button
                                        data-id="{{ $contact->id }}"
                                        wire:click="$dispatch('reject-transfer', { id: {{ $contact->id }} })"
                                        class="btn btn-sm btn-danger text-white"
                                        title="Recusar transferência"
                                        data-bs-toggle="tooltip"
                                    >
                                        <i class="fa-solid fa-times"></i>
                                    </button>
                                </div>
                            @else
                                <div class="d-flex justify-content-center">
                                    <span class="text-muted">Sem solicitação</span>
                                </div>
                            @endif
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
                    title: 'Confirmar transferência de lead?',
                    text: "Esta ação não pode ser desfeita.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Sim',
                    cancelButtonText: 'Cancelar'
                }).then((result) => {
                    if (result.isConfirmed) {
                        @this.dispatch('confirm_transfer', { id: id });
                    }
                });
            });

            $(document).on('click', '.btn-reject-item', function () {
                const id = $(this).data('id');
                Swal.fire({
                    title: 'Recusar transferência de lead?',
                    text: "Esta ação não pode ser desfeita.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Sim',
                    cancelButtonText: 'Cancelar'
                }).then((result) => {
                    if (result.isConfirmed) {
                        @this.dispatch('reject_transfer', { id: id });
                    }
                });
            });
        });
    </script>
@endpush
