
@if (session()->has('message'))
    <div class="alert alert-success" x-data="{ show: true }" x-init="setTimeout(() => show = false, 3000)" x-show="show">
        {{ session('message') }}
    </div>
@endif

<div class="container-fluid mt-4" wire:poll.15s>
    <div class="row mb-3">
        <div class="col-md-8">
            <h1 class="page-title fw-semibold fs-18 mb-0"></h1>
        </div>

        <div class="col-md-4 d-flex justify-content-end">
            <input class="form-control w-75 mx-3" wire:model.live="search" type="search" placeholder="Buscar...">
            <a href="{{ route('estabelecimentos.create') }}" class="btn btn-icon btn-primary btn-wave" data-bs-toggle="tooltip"
               data-bs-placement="top" title="Cadastrar estabelecimento">
                <i class='ni ni-fat-add'></i>
            </a>
        </div>
    </div>

    <div class="table-responsive ">
        <div class="table-responsive">
            <table class="table align-items-center table-flush">
                <thead >
                    <tr>
                        <th scope="col"> ID </th>
                        <th scope="col"> Nome </th>
                        <th scope="col"> Agenda </th>
                        <th scope="col"> Ações </th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($allEstablishments as $establishment)
                        <tr>
                            <td>
                                {{ $establishment->id }}
                            </td>
                            <td>
                                {{ $establishment->name }}
                            </td>
                            <td>
                                @if(!$establishment->company?->google_token)
                                    <a href="{{ route('agenda.setup') }}" class="btn btn-outline-warning btn-sm">
                                        Conectar Google
                                    </a>

                                @else
                                    @if(!$establishment->agenda)
                                        <a href="{{ route('estabelecimentos.agenda.create', $establishment->id) }}" class="btn btn-outline-warning btn-sm">
                                            Criar agenda
                                        </a>
                                    @else
                                        <a href="{{ route('estabelecimentos.agenda.edit', [$establishment->id, $establishment->agenda->id]) }}" class="btn btn-outline-warning btn-sm">
                                            Editar agenda
                                        </a>
                                    @endif
                                @endif

                            </td>
                            <td>
                                <a href="{{route('estabelecimentos.edit', $establishment->id)}}" class="btn btn-sm btn-outline-light">
                                    <i class="fa-solid fa-pencil" title="Editar"></i>
                                </a>
                                <button data-id="{{ $establishment->id }}"
                                        class="btn btn-sm btn-outline-danger btn-delete-item"
                                        title="Excluir Estabelecimento" data-bs-toggle="tooltip">
                                    <i class="fa-solid fa-trash" title="Excluir"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4">Você ainda não possui nenhum estabelecimento cadastrado!</td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        {!! $allEstablishments->links(data:['scrollTo' => false]) !!}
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
                    text: "Esta ação irá excluir todos os registros ligados a este estabelecimento (agenda, agendamentos). Está ação é irreversível.",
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
