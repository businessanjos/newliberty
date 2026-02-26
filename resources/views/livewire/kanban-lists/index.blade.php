<div wire:ignore.self>
    <div class="mb-5 container-fluid mt--9">
        <div class="row">
            <div class="col">
                @include('partials.flash')
            </div>
        </div>
        <div class="row">
            @if (auth()->user()->hasRole('admin'))
                <div class="col d-flex justify-content-end">
                    {{-- <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#listsModal">
                    Adicionar Lista
                </button> --}}
                </div>
            @endif
        </div>
        <div class="row align-items-center">
            <div class="col-auto mb-2">
                <button class="btn bg-transparent filter-kanban" style="border: 1px solid #ced4da">
                    <i class="bi bi-funnel"></i> Filtros
                </button>
            </div>

            <div class="col-md-6 col-lg-6 col-sm-12 mb-2">
                <input type="text" wire:model.defer="search" class="form-control"
                    placeholder="Pesquisar por nome/ telefone">
            </div>

            <div class="col-md-2 col-lg-2 col-sm-12 mb-2">
                <button wire:click="getTasks" class="btn btn-primary">
                    Pesquisar
                </button>
            </div>

            <div class="col-md-1 mb-2">
                <a class="btn bg-transparent " href="{{ route('kanban_lists.index', 1) }}"
                    style="border: 1px solid #2bff00">
                    <i class="fa-solid fa-power-off text-success"></i> Kanban
                </a>
            </div>

            <div class="col-auto mb-2">
                <a class="btn bg-transparent" href="{{ route('kanban-column.index') }}"
                    style="border: 1px solid #ff0000">
                    <i class="fa-solid fa-power-off text-danger"></i> Kanban Personalizado
                </a>
            </div>


        </div>
        <div class="mt-3 row">
            <div class="col-12">
                <div>
                    <div style="overflow-x: auto;">
                        <div class="filter-kanban-tasks d-none">
                            <div x-data="{ filter: 'month' }" class="flex-wrap gap-3 mb-3 d-flex align-items-center ">
                                <label class="px-2 mb-0 fw-bold">Filtros:</label>

                                <select x-model="filter" wire:model="filterPeriod" wire:change="getTasks"
                                    class="col-sm-12 col-md-12 col-lg-2 col-xl-2 pe-0 m-2 form-control form-control-alternative select2init">
                                    <option value="">Selecione</option>
                                    <option value="today">Hoje</option>
                                    <option value="week">Esta semana</option>
                                    <option value="month">Este mês</option>
                                    <option value="quarter">Este trimestre</option>
                                    <option value="year">Este ano</option>
                                    <option value="custom">Personalizado</option>
                                </select>

                                @if (!auth()->user()->hasRole('admin') || auth()->user()->isImpersonating())

                                    <select wire:model="tagFilter" wire:change="getTasks"
                                        class="col-sm-12 col-md-12 col-lg-2 col-xl-2 pe-0 m-2 form-control form-control-alternative select2init">
                                        <option value="">Todas as etiquetas</option>
                                        @foreach ($tags as $tag)
                                            <option value="{{ $tag->id }}">{{ $tag->name }}</option>
                                        @endforeach
                                    </select>
                                @endif

                                <select wire:model="userFilter" wire:change="getTasks"
                                    class="col-sm-12 col-md-12 col-lg-2 col-xl-2 pe-0 m-2 form-control form-control-alternative select2init">
                                    <option value="">Todos os usuarios</option>
                                    @foreach ($users as $user)
                                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                                    @endforeach
                                </select>

                                <template x-if="filter === 'custom'">
                                    <div class="gap-2 d-flex">
                                        <input type="date" wire:model="customStartDate" wire:change="getTasks"
                                            class="w-auto m-2 form-control form-control-alternative select2init form-control-sm">
                                        <input type="date" wire:model="customEndDate" wire:change="getTasks"
                                            class="w-auto m-2 form-control form-control-alternative select2init form-control-sm">
                                    </div>
                                </template>

                                <!-- Spinner de carregamento -->
                                <div wire:loading.delay wire:target="filterPeriod,customStartDate,customEndDate"
                                    class="text-center ml-2">
                                    <div class="spinner-border text-primary d-flex" role="status">
                                        <x-loading.spinner wire:loading.class='rotate-show'
                                            wire:target='filterPeriod,customStartDate,customEndDate' />
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="flex-row d-flex kanban-lists-container" style="gap: 1rem; ">
                            @foreach ($lists as $list)
                                <div class="card kanban-list" data-list-id="{{ $list->id }}"
                                    wire:key="list-{{ $list->id }}">
                                    <div
                                        class="card-header bg-{{ $list->color }}-subtle text-white d-flex justify-content-between">
                                        @if ($editingListId === $list->id)
                                            <input type="text" class="form-control form-control-sm"
                                                wire:model.defer="editingListTitle"
                                                wire:keydown.enter="saveListTitle({{ $list->id }})"
                                                wire:blur="saveListTitle({{ $list->id }})" autofocus />
                                        @else
                                            <h5
                                                style="display:flex; justify-content:space-between; align-items:center; margin:0; width: 100%;">
                                                <span>{{ isset($niche) && $niche == 'Automotivo' && $list->title == 'Consultas' ? 'Visitas' : $list->title }}</span>

                                                <span class="custom-count-badge">
                                                    {{ $tasks[$list->id]['total'] }}
                                                </span>
                                            </h5>
                                        @endif
                                    </div>

                                    <div class="card-body kanban-tasks-container" data-list-id="{{ $list->id }}">

                                        @foreach ($tasks[$list->id]['data'] as $task)
                                            @if (!is_null($company) && $task['user_id'] == $company->id)
                                                <div class="flex-row mb-2 card kanban-task d-flex align-items-center p-1"
                                                    data-task-id="{{ $task['id'] }}"
                                                    data-negotiation-id="{{ $task['negotiation_id'] }}"
                                                    wire:key="task-{{ $task['id'] }}-{{ $list->id }}"
                                                    style="cursor: grab;">

                                                    <a href="{{ route('chat.index', ['contact_id' => $task['contact_id'] ?? null]) }}"
                                                        class="rounded-circle bg-ryko text-white d-flex justify-content-center align-items-center"
                                                        style="width: 40px; height: 40px; font-weight: bold; font-size: 1.2rem;">
                                                        {{ strtoupper(substr($task['name'], 0, 1)) }}
                                                    </a>

                                                    @if (!$task['negotiation_id'])
                                                        <div class="ml-3">
                                                            <strong>
                                                                <a
                                                                    href="{{ route('chat.index', ['contact_id' => $task['contact_id'] ?? null]) }}">
                                                                    {{ Str::limit($task['name'], 20) }}
                                                                </a>
                                                            </strong>
                                                            <br>
                                                            <small
                                                                class="text-muted">{{ telefone($task['phone']) }}</small>
                                                        </div>
                                                    @else
                                                        <div class="ml-1 d-flex flex-column flex-grow-1">
                                                            <strong>
                                                                <a
                                                                    href="{{ route('chat.index', ['contact_id' => $task['contact_id'] ?? null]) }}">
                                                                    {{ Str::limit($task['name'], 20) }}
                                                                </a>
                                                                <span>
                                                                    - {{ $task['negotiation_name'] }}
                                                                </span>
                                                            </strong>
                                                            <span class="badge bg-ryko">Negociação</span>
                                                        </div>
                                                    @endif
                                                </div>
                                                <div class="row justify-content-center">
                                                    @if (
                                                        $loop->index + 1 == sizeof($tasks[$list->id]['data']) &&
                                                            sizeof($tasks[$list->id]['data']) < $tasks[$list->id]['total']
                                                    )
                                                        <button class="btn btn-sm btn-primary"
                                                            wire:click='loadMoreTasks({{ $list->id }})'
                                                            wire:loading.remove
                                                            wire:target='loadMoreTasks({{ $list->id }})'>
                                                            Carregar Mais
                                                        </button>
                                                        <x-loading.spinner wire:loading.class='rotate-show'
                                                            wire:target='loadMoreTasks({{ $list->id }})' />
                                                    @endif
                                                </div>
                                            @elseif (auth()->user()->hasRole('admin') && is_null($company))
                                                <div class="flex-row p-2 mb-2 card kanban-task d-flex align-items-center"
                                                    data-task-id="{{ $task['id'] }}"
                                                    data-negotiation-id="{{ $task['negotiation_id'] }}"
                                                    wire:key="task-{{ $task['id'] }}-{{ $list->id }}"
                                                    style="cursor: grab;">

                                                    <a href="{{ route('chat.index', ['contact_id' => $task['contact_id'] ?? null]) }}"
                                                        class="rounded-circle bg-ryko text-white d-flex justify-content-center align-items-center"
                                                        style="width: 40px; height: 40px; font-weight: bold; font-size: 1.2rem;">
                                                        {{ strtoupper(substr($task['name'], 0, 1)) }}
                                                    </a>

                                                    <div class="ml-3">
                                                        <strong>
                                                            <a
                                                                href="{{ route('chat.index', ['contact_id' => $task['contact_id'] ?? null]) }}">
                                                                {{ Str::limit($task['name'], 20) }}
                                                            </a>
                                                        </strong>
                                                        <br>
                                                        <small
                                                            class="text-muted">{{ telefone($task['phone']) }}</small>


                                                    </div>
                                                </div>

                                                <div class="row justify-content-center">
                                                    @if (
                                                        $loop->index + 1 == sizeof($tasks[$list->id]['data']) &&
                                                            sizeof($tasks[$list->id]['data']) < $tasks[$list->id]['total']
                                                    )
                                                        <button class="btn btn-sm btn-primary"
                                                            wire:click='loadMoreTasks({{ $list->id }})'
                                                            wire:loading.remove
                                                            wire:target='loadMoreTasks({{ $list->id }})'>
                                                            Carregar Mais
                                                        </button>
                                                        <x-loading.spinner wire:loading.class='rotate-show'
                                                            wire:target='loadMoreTasks({{ $list->id }})' />
                                                    @endif
                                                </div>
                                            @endif
                                        @endforeach

                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('livewire:init', function() {
            $(document).on('click', '.btn-delete-item', function(e) {
                e.preventDefault();
                var $this = $(this);

                Swal.fire({
                    title: 'Você tem certeza?',
                    text: "Você realmente deseja apagar esse registro?",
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
            })

            new Sortable(document.querySelector('.kanban-lists-container'), {
                animation: 150,
                handle: '.movable',
                ghostClass: 'sortable-ghost',
                onEnd: function(evt) {
                    const items = Array.from(evt.from.children).map((child, index) => {
                        return {
                            value: child.dataset.listId,
                            order: index + 1
                        };
                    });
                    @this.updateListOrder(items);
                }
            });

            document.querySelectorAll('.kanban-tasks-container').forEach((container) => {
                new Sortable(container, {
                    group: 'shared-tasks',
                    animation: 150,
                    ghostClass: 'sortable-ghost',
                    onEnd: function(evt) {
                        console.log(evt)
                        const taskId = evt.item.dataset.taskId;
                        const oldListId = evt.from.dataset.listId;
                        const newListId = evt.to.dataset.listId;
                        const newIndex = evt.newIndex + 1;
                        const negotiationId = evt.item.dataset.negotiationId ? evt.item.dataset.negotiationId : null;

                        @this.updateTaskOrder({
                            taskId: taskId,
                            oldListId: oldListId,
                            newListId: newListId,
                            newOrder: newIndex,
                            negotiationId: negotiationId
                        });
                    }
                });
            });

            $(document).ready(function() {
                window.addEventListener('close-modal-listedit', function() {
                    $('#listsEditModal').modal('hide');
                });

                window.addEventListener('close-modal-list', function() {
                    $('#listsModal').modal('hide');
                });

                window.addEventListener('close-modal-task', function() {
                    $('#tasksModal').modal('hide');
                });

                $('.filter-kanban').on('click', function() {
                    $(this).toggleClass('active'); // muda estado do botão

                    // mostra/esconde os campos
                    $('.filter-kanban-tasks').toggleClass('d-none', !$(this).hasClass('active'));
                });
            });

        });
    </script>
</div>
