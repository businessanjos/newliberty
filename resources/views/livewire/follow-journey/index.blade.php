<div>
       
    @if (session()->has('message'))
        <div class="alert alert-success alert-dismissible fade show" role="alert" 
            x-data="{ show: true }" x-init="setTimeout(() => show = false, 3000)" x-show="show">
            {{ session('message') }}
        </div>
    @endif

    <div class="row mb-3">
        <div class="col-md-6">
            <h1 class="page-title fw-semibold fs-18 mb-0">Jornadas</h1>
        </div>
        <div class="col-md-6 d-flex justify-content-end">
            <input class="form-control w-75 mx-3" wire:model.live="search" type="search" placeholder="Buscar por Jornada">
            <a href="{{ route('journeys.create') }}" class="btn btn-icon btn-primary btn-wave" data-bs-toggle="tooltip"
               data-bs-placement="top" title="Cadastrar Jornada">
                <i class='ni ni-fat-add'></i> 
            </a>
        </div>
        <div class="col-md-12">
            <p>Total de leads ativos: {{ $leadsActive }}</p>
        </div>
    </div>

    <div class="card p-3 table-responsive">
        @if($journeys->count())
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Jornada</th>
                        <th>Etiquetas</th>
                        <th>Status</th>
                        <th>Leads Ativos</th>
                        <th>Reativação</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($journeys as $journey)
                        <tr wire:key="media_{{ $journey->id }}">
                            <td>{{ $journey->title }}</td>
                            <td>
                                {{ count($journey->followUpMessages->flatMap->tags) ? $journey->followUpMessages->flatMap->tags->pluck('name')->unique()->implode(', ') : 'Sem etiquetas' }}
                            </td>
                            <td> 
                                <span class="badge {{ $journey->status == 1 ? 'bg-ryko text-dark' : 'bg-light text-dark' }}">
                                    {{ $journey->status == 1 ? 'Ativa' : 'Pausada' }}
                                </span>
                            </td>
                            <td>{{ $journey->total_contacts }}</td>
                            <td>{{ $journey->reactive_percent }} %</td>
                            <td class="d-flex gap-1">
                                <a href="{{ route('journeys.edit', $journey->id) }}" class="btn btn-sm btn-outline-light">
                                    <i class="fa-solid fa-pencil" title="Editar"></i>
                                </a>
                                <button wire:click="activeDeactive({{ $journey->id }})" class="btn btn-sm btn-outline-light">
                                    @if ($journey->status == 1)
                                        <i class="fa-solid fa-pause" title="Pausar"></i>
                                    @else
                                        <i class="fa-solid fa-play" title="Ativar"></i>
                                    @endif
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-light" data-bs-toggle="modal" data-bs-target="#journeyModal{{ $journey->id }}">
                                    <i class="fa-solid fa-eye" title="Visualizar"></i>
                                </button>
                                @include('livewire.follow-up-rules-media.partials.show' , ['journey' => $journey])

                                <button type="button" 
                                        class="btn btn-sm btn-outline-light"
                                        data-bs-toggle="modal"
                                        data-bs-target="#reportModal{{ $journey->id }}"
                                        onclick="Livewire.dispatch('loadReport', { journeyId: {{ $journey->id }} })">
                                    <i class="fa-solid fa-chart-line" title="Relatório"></i>
                                </button>

                                @livewire('follow-journey.report-details', ['journeyId' => $journey->id], key($journey->id))

                                <button type="button" data-id="{{ $journey->id }}"
                                        class="btn btn-sm btn-outline-danger btn-delete-journey">
                                    <i class="fa-solid fa-trash" title="Excluir"></i>
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p>Nenhuma jornada cadastrada.</p>
        @endif
    </div>
</div>

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('livewire:init', function () {
            $(document).on('click', '.btn-delete-journey', function (e) {
                e.preventDefault();
                const $this = $(this);
                
                Swal.fire({
                    title: 'Você tem certeza?',
                    text: "Você realmente deseja remover essa jornada ?",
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
