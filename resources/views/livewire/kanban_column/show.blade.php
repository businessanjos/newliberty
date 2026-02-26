<div
    x-data="{ open: @entangle('showModal') }"
    x-cloak
    @keydown.escape.window="open = false">

    <template x-if="open">
        <div
            class="modal fade show d-block"
            tabindex="-1"
            role="dialog"
            style="background-color: rgba(0, 0, 0, 0.5);"
            x-on:click.self="open = false"
            x-transition>
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title">Visualizar Etapas: </h5>
                        <button type="button" id="closeModalPimba" class="btn-close btn-close-white" @click="open = false"></button>
                    </div>

                    <div class="modal-body">
                        @if ($columns && $columns->count() > 0)
                            <ul class="list-group">
                                @foreach ($columns as $column)
                                    <li class="list-group-item d-flex align-items-center position-relative"
                                        style="color: #000;">
                                        
                                        <span style="position: relative; z-index: 2;" class="me-auto">{{ $column->description }}</span>
                                        
                                        <span style="
                                            position: absolute;
                                            top: 0; left: 0;
                                            width: 100%; height: 100%;
                                            background-color: {{ $column->color }};
                                            opacity: 0.4;
                                            z-index: 1;
                                        ">
                                        </span>

                                        <a wire:click="$dispatch('openEditKanbanColumn', { KanbanColumnId: {{ $column->id }} })" style="cursor: pointer !important; z-index: 2;" class="btn btn-sm btn-outline-primary">
                                            <i class="fa-solid fa-pen"></i>
                                        </a>
                                        
                                        <button type="button" 
                                            class="btn btn-sm btn-outline-danger ms-2" 
                                            style="z-index: 2;" 
                                            wire:click="deleteKanbanColumn({{ $column->id }})">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>

                                    </li>

                                @endforeach
                            </ul>
                        @else
                            <p class="text-muted text-center m-0">Nenhuma coluna encontrada para este quadro.</p>
                        @endif
                    </div>

                </div>
            </div>
        </div>
    </template>
</div>