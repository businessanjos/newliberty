@section('admin_title')
    Usuários - Customer Success
@endsection

@if (session()->has('message'))
    <div class="alert alert-success" x-data="{ show: true }" x-init="setTimeout(() => show = false, 3000)" x-show="show">
        {{ session('message') }}
    </div>
@endif

<div class="container-fluid mt-4" wire:poll.15s>
    <div class="row mb-3">
        <div class="col-md-8">
            <h1 class="page-title fw-semibold fs-18 mb-0">Suporte - CS</h1>
        </div>
        <div class="col-md-4 d-flex justify-content-end">
            <input class="form-control w-75 mx-3" wire:model.live="search" type="search" placeholder="Buscar...">
            <a href="{{ route('admin.support.create') }}" class="btn btn-icon btn-primary btn-wave" data-bs-toggle="tooltip"
               data-bs-placement="top" title="Cadastrar Usuario">
                <i class='ni ni-fat-add'></i>
            </a>
        </div>
    </div>

    <div class="table-responsive bg-white">
        <table class="table text-nowrap table-bordered">
            <thead>
                <tr>
                    <th scope="col">Nome</th>
                    <th scope="col">Email</th>
                    <th class="w-100px" scope="col">Ações</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($supports as $support)
                
                    <tr wire:key="media_{{ $support->id }}">
                        <td>{{ $support->name }}</td>
                        <td>{{ $support->email }}</td>
                        <td>
                            <div class="hstack gap-2 flex-wrap">
                                <input type="hidden" id="token" value="{{ csrf_token() }}">
                                
                                <a href="{{ route('admin.support.edit', $support->id) }}"
                                   class="btn btn-sm btn-outline-light" title="Editar Mídia"
                                   data-bs-toggle="tooltip">
                                   <i class="fa-solid fa-pencil"></i>
                                </a>

                                <button data-id="{{ $support->id }}" wire:click="delete"
                                        class="btn btn-sm btn-outline-danger btn-delete-item"
                                        title="Excluir Mídia" data-bs-toggle="tooltip">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr class="text-center">
                        <td colspan="3">Nenhum registro encontrado.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {!! $supports->links(data:['scrollTo' => false]) !!}
    </div>
</div>

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('livewire:init', function () {
            $(document).on('click', '.btn-delete-item', function (e) {
                e.preventDefault();
                const $this = $(this);

                Swal.fire({
                    title: 'Você tem certeza?',
                    text: "Você realmente deseja remover esse registro?",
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
