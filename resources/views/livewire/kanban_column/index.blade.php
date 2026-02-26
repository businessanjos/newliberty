<div>
    @if(session()->has('success'))
        <div class="alert alert-success mt-3">{{ session('success') }}</div>
    @endif

    @if(session()->has('error'))
        <div class="alert alert-danger mt-3">{{ session('error') }}</div>
    @endif
    
    @if ($pipedriveToken)
        <div class="mb-3">
            <button class="btn {{ $pipeLineIntegration ? 'btn-outline-success' : 'btn-outline-secondary' }}"
                    data-bs-toggle="modal"
                    data-bs-target="#pipedriveModal">

                <i class="fa-brands fa-pipedrive"></i>

                @if ($pipeLineIntegration)
                    Pipedrive conectado
                @else
                    Integração com Pipedrive
                @endif
            </button>

            @if ($pipeLineIntegration)
                <small class="text-success ms-2">
                    <i class="fa-solid fa-circle-check"></i>
                    {{ $pipeLineIntegration }}
                </small>
            @endif
        </div>
    @endif

    <div class="d-flex flex-column flex-md-row align-items-md-center gap-2 mb-3">
        <div class="form-group">
            <label for="kanbanId" class="form-label">LIBERTY</label>
            <select wire:model.live="kanbanId" class="form-control" style="max-width: 400px;">
                <option value="">Selecione</option>
                <option value="create">Criar Kanban</option>
                @foreach ($kanbans as $kanban)
                    <option value="{{ $kanban->id }}">{{ $kanban->name }}</option>
                @endforeach
            </select>
        </div>

        <button class="btn bg-transparent filter-kanban" style="border: 1px solid #ced4da">
            <i class="bi bi-funnel"></i> Filtros
        </button>

        @if ($kanbanId)
            <button wire:click="$dispatch('openCreateKanbanColumn', { kanbanBoardId: {{ $kanbanId }} })"
                class="btn btn-outline-success">
                <i class="fa-solid fa-columns fs-5"></i> Adicionar Coluna
            </button>

            <button wire:click="$dispatch('openShowKanbanColumn', { kanbanBoardId: {{ $kanbanId }} })"
                class="btn btn-outline-warning">
                <i class="fa-solid fa-eye fs-5"></i> Visualizar Colunas
            </button>
        @endif

        <div class="ms-md-auto d-flex gap-2 justify-content-end ">

            <div class="col-auto">
                <a class="btn bg-transparent d-flex align-items-center"
                href="{{ route('kanban_lists.index', 1) }}"
                style="border: 1px solid #ff0000;">
                    <i class="fa-solid fa-power-off text-danger me-1"></i>
                    <span>Kanban</span>
                </a>
            </div>

            <div class="col-auto">
                <a class="btn bg-transparent d-flex align-items-center"
                href="{{ route('kanban-column.index') }}"
                style="border: 1px solid #2bff00;">
                    <i class="fa-solid fa-power-off text-success me-1"></i>
                    <span>Kanban Personalizado</span>
                </a>
            </div>
        </div>
    </div>

    <div class="filter-kanban-tasks d-none" wire:ignore.self>

        <div x-data="{ filter: 'today' }" class="flex-wrap gap-3 mb-3 d-flex align-items-center ">
            <div class="col-auto mb-2">
                <input type="text" wire:model.live="search" class="form-control"
                    placeholder="Pesquisar por nome/telefone">
            </div>
            <label class="px-2 mb-0 fw-bold">Filtros:</label>

            <select x-model="filter" wire:model="filterPeriod" wire:change="applyFilter"
                class="col-sm-12 col-md-12 col-lg-2 pe-0 m-2 form-control form-control-alternative select2init">
                <option value="">Selecione</option>
                <option value="today">Hoje</option>
                <option value="week">Esta semana</option>
                <option value="month">Este mês</option>
                <option value="quarter">Este trimestre</option>
                <option value="year">Este ano</option>
                <option value="custom">Personalizado</option>
            </select>

            @if (!auth()->user()->hasRole('admin') || auth()->user()->isImpersonating())
                <select wire:model.live="tagFilter"
                    class="col-sm-12 col-md-12 col-lg-2 pe-0 m-2 form-control form-control-alternative select2init">
                    <option value="">Todas as etiquetas</option>
                    @foreach ($tags as $tag)
                        <option value="{{ $tag->id }}">{{ $tag->name }}</option>
                    @endforeach
                </select>
            @endif

            <select wire:model.live="userFilter"
                class="col-sm-12 col-md-12 col-lg-2 pe-0 m-2 form-control form-control-alternative select2init">
                <option value="">Todos os usuarios</option>
                @foreach ($users as $user)
                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                @endforeach
            </select>

            <template x-if="filter === 'custom'">
                <div class="gap-2 d-flex">
                    <input type="date" wire:model.live="customStartDate"
                        class="w-auto m-2 form-control form-control-alternative form-control-sm">
                    <input type="date" wire:model.live="customEndDate"
                        class="w-auto m-2 form-control form-control-alternative form-control-sm">
                </div>
            </template>

            <div wire:loading.delay wire:target="filterPeriod,customStartDate,customEndDate,tagFilter,search"
                class="text-center ml-2">
                <div class="spinner-border text-primary d-flex" role="status">
                    <x-loading.spinner />
                </div>
            </div>
        </div>
    </div>

    @if ($columns)
        <div class="d-flex flex-row flex-nowrap overflow-auto" style="gap: 1rem;" wire:sortable-group="updateContactOrder">
            @foreach ($columns as $column)
                @php
                    $bgColor = hex_to_rgba($column->color, 0.2);
                @endphp
                <div class="card" style="width: 200px;" wire:key="column-{{ $column->id }}" wire:sortable-group.item-group="{{ $column->id }}">
                    <div class="card-header text-white" style="background-color: {{ $bgColor }};
                        color: {{ $column->color }};
                        border-color: {{ $column->color }};
                        border-radius: 10px;">
                        <h5 style="display:flex; justify-content:space-between; align-items:center; margin:0;">
                            <span>{{ $column->description }}</span>
                            <span class="custom-count-badge">{{ $column->kanbanColumnContacts->count() }}</span>
                        </h5>
                    </div>
                    <div class="card-body p-2" style="min-height: 100px;">
                        @forelse ($column->kanbanColumnContacts as $pivot)
                            @if ($pivot->contact)
                                @if(!$pivot->negotiation)
                                    <div class="d-block mb-2 p-2 card kanban-task"
                                        wire:key="pivot-{{ $pivot->id }}"
                                        wire:sortable-group.item="{{ $pivot->id }}">
                                        <div class="ml-3">
                                            <strong>
                                                <a
                                                    href="{{ route('chat.index', ['contact_id' => $pivot->contact->id ?? null]) }}">
                                                    {{ Str::limit($pivot->contact->name, 20) }}
                                                </a>
                                            </strong>
                                            <br>
                                            <small class="text-muted">{{ telefone($pivot->contact->phone) }}  </small>
                                        </div>
                                    </div>
                                @else
                                    <div class="d-block mb-2 p-2 card kanban-task"
                                        wire:key="pivot-{{ $pivot->id }}"
                                        wire:sortable-group.item="{{ $pivot->id }}">
                                        <div class="ml-3">
                                            <strong>
                                                <a
                                                    href="{{ route('chat.index', ['contact_id' => $pivot->contact->id ?? null]) }}">
                                                    {{ Str::limit($pivot->contact->name, 20) }} - {{ $pivot->negotiation->name }}
                                                </a>
                                            </strong>
                                            <br>
                                            <span class="badge bg-ryko">Negociação</span>
                                        </div>
                                    </div>
                                @endif
                            @endif
                        @empty
                            <span class="text-muted d-block text-center p-3">Sem Leads</span>
                        @endforelse
                    </div>
                </div>
            @endforeach
        </div>
    @endif
    
    {{-- MODAL --}}
    <div wire:ignore.self class="modal fade" id="pipedriveModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content">

                {{-- HEADER --}}
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fa-brands fa-pipedrive"></i>
                        Integração com Pipedrive
                    </h5>

                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>


                {{-- BODY --}}
                <div class="modal-body">

                    {{-- Feedback --}}
                    @if(session()->has('success'))
                        <div class="alert alert-success shadow-sm">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if(session()->has('error'))
                        <div class="alert alert-danger shadow-sm">
                            {{ session('error') }}
                        </div>
                    @endif


                    {{-- ===================== --}}
                    {{-- STATUS: JÁ INTEGRADO --}}
                    {{-- ===================== --}}
                    @if ($pipeLineIntegration)
                        <div class="card mb-3 border-success shadow-sm">
                            <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-2">

                                <div>
                                    <span class="badge bg-success mb-1">
                                        <i class="fa-solid fa-link"></i> Conectado
                                    </span>

                                    <div>
                                        <strong>{{ $pipeLineIntegration }}</strong>
                                        <br>
                                        <small class="text-muted">
                                            Sincronização ativa entre Liberty e Pipedrive.
                                        </small>
                                    </div>
                                </div>

                                <button wire:click="$dispatch('confirm-disconnect')"
                                        class="btn btn-outline-danger btn-sm">
                                    <i class="fa-solid fa-unlink"></i>
                                    Desconectar
                                </button>
                            </div>
                        </div>
                    @endif

                    {{-- ================================= --}}
                    {{-- CONFIGURAÇÃO: NÃO INTEGRADO --}}
                    {{-- ================================= --}}
                    @if (!$pipeLineIntegration)

                        {{-- Explicação --}}
                        <div class="card shadow-sm" style="border: solid 1px; border-color: #ced4da; padding: 10px;">
                            <strong>Como funciona</strong>
                            <ul class="mb-0 ps-3">
                                <li>Sincroniza negócios entre Liberty e Pipedrive</li>
                                <li>Você pode usar um pipeline existente</li>
                                <li>Ou criar um novo automaticamente</li>
                            </ul>
                        </div>

                        {{-- Pipeline existente --}}
                        @if ($pipelines)
                            <div class="card mb-3 shadow-sm">
                                <div class="card-body">

                                    <label class="form-label">
                                        <strong>Usar pipeline existente</strong>
                                    </label>

                                    <select wire:model.live="pipelineId"
                                            wire:change="changePipeline"
                                            class="form-control">
                                        <option value="">Selecione a pipeline</option>
                                        @foreach ($pipelines as $id => $name)
                                            <option value="{{ $id }}">{{ $name }}</option>
                                        @endforeach
                                    </select>

                                    <small class="text-muted">
                                        ⚠ As etapas devem ter o mesmo nome das colunas da Liberty.
                                    </small>

                                </div>
                            </div>
                        @endif

                        {{-- Criar nova --}}
                        <div class="card shadow-sm">
                            <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-2">

                                <div>
                                    <strong>Criar nova pipeline</strong>
                                    <br>
                                    <small class="text-muted">
                                        Será criada automaticamente com base nas colunas da Liberty.
                                    </small>
                                </div>

                                <button wire:click="$dispatch('createPipedrive')"
                                        class="btn btn-outline-primary">
                                    <i class="fa-solid fa-plus"></i>
                                    Criar automaticamente
                                </button>

                            </div>
                        </div>

                    @endif

                </div>

            </div>
        </div>
    </div>

    <livewire:kanban_column.create />
    <livewire:kanban_column.show />
    <livewire:kanban_column.edit />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('livewire:init', function () {
            $(document).ready(function () {
                $('.filter-kanban').on('click', function () {
                    $(this).toggleClass('active');
                    $('.filter-kanban-tasks').toggleClass('d-none', !$(this).hasClass('active'));
                });
            });

            Livewire.on('confirm-disconnect', () => {
                Swal.fire({
                    title: 'Desconectar integração?',
                    text: "A sincronização será interrompida, mas os dados existentes não serão removidos.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Sim, desconectar',
                    cancelButtonText: 'Cancelar'
                }).then((result) => {
                    if (result.isConfirmed) {
                        @this.unIntegrate();
                    }
                });
            });

            Livewire.on('createPipedrive', () => {
                Swal.fire({
                    title: 'Confirmar sincronização?',
                    text: "A integração com o Pipedrive será criada.",
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Confirmar',
                    cancelButtonText: 'Cancelar'
                }).then((result) => {
                    if (result.isConfirmed) {
                        @this.createPipedrive();
                    }
                });
            });

            Livewire.on('close-pipedrive-modal', () => {
                let modal = bootstrap.Modal.getInstance(document.getElementById('pipedriveModal'));
                modal.hide();
            });
        });
    </script>
</div>
