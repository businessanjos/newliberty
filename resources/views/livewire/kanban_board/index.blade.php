<div>
    @section('admin_title')
        Cadastro de Kanban Personalizado
    @endsection
    
    <div class="row">
        @if(session()->has('success'))
            <div class="alert alert-success mt-3">{{ session('success') }}</div>
        @endif

        @if(session()->has('error'))
            <div class="alert alert-danger mt-3">{{ session('error') }}</div>
        @endif

        <div class="col-md-8 d-flex justify-content-end mt-3 mb-3">
            <input
                class="form-control mx-3"
                wire:model.live="search"
                type="search"
                placeholder="Pesquisar pelo nome">
        </div>

        <div class="col-md-4 d-flex justify-content-end mt-3 mb-3">
            <a href="{{ route('kanban-board.create') }}" 
               class="btn btn-icon btn-primary btn-wave" 
               data-bs-toggle="tooltip"
               title="Cadastrar Kanban">
                <i class="fa-solid fa-plus fa-xl"></i>
            </a>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table align-items-center table-striped">
            <thead>
                <tr>
                    <th scope="col">Nome</th>
                    <th class="text-center" scope="col">Ações</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($kanbans as $index => $kanban)
                    <tr
                        wire:key="kanban-{{ $kanban->id }}-{{ $page ?? 1 }}-{{ $index }}"
                        x-data="{
                            deleteItem(id) {
                                Swal.fire({
                                    title: 'Você tem certeza?',
                                    text: 'Você realmente deseja remover esse registro?',
                                    icon: 'warning',
                                    showCancelButton: true,
                                    confirmButtonColor: '#3085d6',
                                    cancelButtonColor: '#d33',
                                    confirmButtonText: 'Sim',
                                    cancelButtonText: 'Não'
                                }).then((result) => {
                                    if (result.isConfirmed) {
                                        $wire.set('itemId', id);
                                        $wire.call('delete');
                                    }
                                });
                            }
                        }">
                        
                        <td>{{ $kanban->name }}</td>
                       
                        <td class="text-center">
                            <div class="hstack gap-2 justify-content-center">
                                <a
                                    href="{{ route('kanban-column.index', session('kanban_id') ?? $kanban->id) }}"
                                    class="btn btn-sm btn-outline-warning"
                                    title="Visualizar etapas"
                                    data-bs-toggle="tooltip">
                                    <i class="fa-solid fa-eye"></i>
                                </a>

                                <a
                                    href="{{ route('kanban-board.edit', $kanban->id) }}"
                                    class="btn btn-sm btn-outline-light"
                                    title="Editar"
                                    data-bs-toggle="tooltip">
                                    <i class="fa-solid fa-pen"></i>
                                </a>

                                <button
                                    data-id="{{ $kanban->id }}"
                                    class="btn btn-sm btn-outline-danger btn-delete-kanban"
                                    title="Excluir"
                                    data-bs-toggle="tooltip">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center text-muted">
                            Nenhum registro encontrado
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <livewire:kanban_column.create />
    <livewire:kanban_column.show />

    <div class="mt-3">
        {{ $kanbans->links(data:['scrollTo' => false]) }}
    </div>
</div>
@script
<script>
    $wire.on('showSuccessMessage', () => {
        Swal.fire({
            title: 'Sucesso!',
            text: "Coluna criada com sucesso!",
            icon: 'success',
            confirmButtonColor: '#3085d6',
            confirmButtonText: 'Ok',
        })
    })
    
</script>
@endscript
@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('livewire:init', function () {
            $(document).on('click', '.btn-delete-kanban', function (e) {
                e.preventDefault();
                const $this = $(this);
                
                Swal.fire({
                    title: 'Você tem certeza?',
                    text: "Você realmente deseja remover esse Kanban ?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Sim',
                    cancelButtonText: 'Não'
                }).then((result) => {
                    if (result.isConfirmed) {
                        @this.set('itemId', $this.data('id'));
                        @this.dispatch('delete');
                    }
                });
            });
        });
    </script>
@endpush