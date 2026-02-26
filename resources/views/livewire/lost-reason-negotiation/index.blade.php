<div>
    <div class="row">
        <div class="col-md-12">
            <h1>Motivos de Perda de Negociação</h1>
        </div>

        <div class="col-md-6 mt-3 mb-3">
            <input class="form-control" wire:model.live="search" type="search" placeholder="Pesquisar descrição...">
        </div>

        <div class="col-md-6 d-flex justify-content-end mt-3 mb-3">
            <button data-toggle="modal" data-target="#modalCreateLostReason" class="btn btn-primary">
                + Novo Motivo
            </button>
        </div>
    </div>

    <ul class="nav nav-tabs mb-4">
        <li class="nav-item">
            <button class="nav-link {{ $activeTab === 'ativos' ? 'active fw-bold' : '' }}"
                    wire:click="setTab('ativos')" type="button">
                Ativos
            </button>
        </li>
        <li class="nav-item">
            <button class="nav-link {{ $activeTab === 'inativos' ? 'active fw-bold' : '' }}"
                    wire:click="setTab('inativos')" type="button">
                Inativos
            </button>
        </li>
    </ul>

    <div class="table-responsive">
        <table class="table align-items-center">
            <thead>
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Descrição</th>
                    <th scope="col">Data de Cadastro</th>
                    <th class="text-center" scope="col">Ações</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($lostReasons as $reason)
                    <tr wire:key="reason-{{ $reason->id }}">
                        <td>{{ $reason->id }}</td>
                        <td class="fw-semibold">{{ $reason->description }}</td>
                        <td>{{ $reason->created_at->format('d/m/Y H:i') }}</td>
                        <td class="text-center">
                            @if($activeTab === 'ativos')
                                <button class="btn btn-sm btn-outline-primary"
                                        wire:click="$dispatch('openEditLostReasonModal', { id: {{ $reason->id }} })"
                                        data-toggle="modal" data-target="#modalEditLostReason">
                                    <i class="fa-solid fa-pen"></i>
                                </button>
                                <button class="btn btn-sm btn-outline-danger btn-delete-lost-reason"
                                        data-id="{{ $reason->id }}">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            @else
                                <button class="btn btn-sm btn-outline-success"
                                        wire:click="restore({{ $reason->id }})" title="Restaurar">
                                    <i class="fa-solid fa-undo"></i> Restaurar
                                </button>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted">Nenhum motivo encontrado.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-4 d-flex justify-content-between align-items-center">
            <select wire:model.live="perPage" class="form-select w-auto">
                <option value="10">10</option>
                <option value="25">25</option>
            </select>
            {{ $lostReasons->links() }}
        </div>
    </div>

    <livewire:lost-reason-negotiation.edit>
    <livewire:lost-reason-negotiation.create>
</div>

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('livewire:init', function () {
            $(document).on('click', '.btn-delete-lost-reason', function () {
                const id = $(this).data('id');

                Swal.fire({
                    title: 'Remover Motivo?',
                    text: "Este item será movido para a lixeira (inativos).",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Sim, remover',
                    cancelButtonText: 'Cancelar'
                }).then((result) => {
                    if (result.isConfirmed) {
                        @this.delete(id);
                    }
                });
            });

            $wire.on('lostReasonDeleted', () => {
                Swal.fire({
                    title: 'Removido!',
                    text: 'O motivo foi desativado com sucesso.',
                    icon: 'success',
                    timer: 2000,
                    showConfirmButton: false
                });
            });
        });
    </script>
@endpush
