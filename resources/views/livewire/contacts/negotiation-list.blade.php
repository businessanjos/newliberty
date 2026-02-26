<div class="mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3 cursor-pointer w-100"
        data-bs-toggle="collapse"
        data-bs-target="#collapseNegotiations"
        aria-expanded="false"
        style="cursor: pointer;">

        <div class="d-flex align-items-center">
            <h4 class="m-0">Negócios ({{ $negotiations->count() }})</h4>

            <span class="text-muted ms-2 small">
                · R$ {{ number_format($negotiations->sum('estimated_value') / 100, 2, ',', '.') }}
            </span>
        </div>

        <i class="fa-solid fa-chevron-down text-muted"></i>
    </div>

    <div class="collapse" id="collapseNegotiations">
        @foreach ($negotiations as $neg)
            <div class="card bg-dark border-secondary mb-3 shadow-sm">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <div class="d-flex flex-row align-items-center">
                                <h4 class="m-0 mr-1">{{ $neg->name }} -</h4>
                                <h4 class="m-0">
                                    Status:
                                    <h4 class="@switch($neg->status)
                                        @case('CLOSE')
                                            text-success
                                            @break
                                        @case('LOST')
                                            text-danger
                                            @break
                                        @case('OPEN')
                                            text-warning
                                            @break
                                    @endswitch m-0 ml-1">
                                    @switch($neg->status)
                                        @case('CLOSE')
                                            Fechada
                                            @break
                                        @case('LOST')
                                            Perdida
                                            @break
                                        @case('OPEN')
                                            Aberta
                                            @break
                                    @endswitch
                                    </h4>

                                </h4>
                            </div>
                            <div class="d-flex flex-wrap gap-2 mt-2">
                                @foreach ($neg->products as $product)
                                    <span class="badge rounded-pill border border-light bg-transparent badge-text">
                                        <i class="fa-solid fa-box me-1"></i> {{ $product->name }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                        <div class="text-end">
                            <div class="d-flex align-items-center justify-content-end
                                @switch($neg->status)
                                    @case('CLOSE')
                                        text-success
                                        @break
                                    @case('LOST')
                                        text-danger
                                        @break
                                    @case('OPEN')
                                        text-warning
                                        @break
                                @endswitch
                                fw-bold h5"
                            >
                                @switch($neg->status)
                                    @case('CLOSE')
                                        <i class="fa-solid fa-circle-check me-1"></i>
                                        @break
                                    @case('LOST')
                                        <i class="fa-solid fa-circle-xmark text-danger me-1"></i>
                                        @break
                                    @case('OPEN')
                                        <i class="fa-solid fa-circle-dot text-warning me-1"></i>
                                        @break
                                @endswitch
                                R$ {{ number_format($neg->estimated_value / 100, 2, ',', '.') }}
                                @if (is_null($neg->lost_reason_negotiation_id))
                                    <i class="fa-solid fa-pencil text-muted ms-2 cursor-pointer"
                                        style="font-size: 0.9rem;"
                                        wire:click="$dispatch('openEditNegotiationModal', { id: {{ $neg->id }} })">
                                    </i>
                                @endif
                            </div>
                        </div>
                    </div>

                    @if (is_null($neg->lost_reason_negotiation_id))
                        <div
                            class="d-flex flex-column flex-md-row justify-content-md-between align-items-center mt-3 pt-2 border-top border-secondary gap-3">
                            <div class="small text-muted">
                                <i class="fa-solid fa-user me-1"></i> {{ $neg->user->name ?? 'Sem responsável' }}
                                <i class="fa-solid fa-calendar ms-3 me-1"></i> {{ $neg->created_at->format('d/m/Y') }}
                            </div>

                            <div class="d-flex gap-2">
                                <select class="form-select form-select-sm w-auto"
                                    wire:key="select-stage-{{ $neg->id }}"
                                    wire:change="updateStage({{ $neg->id }}, $event.target.value)"
                                    wire:loading.attr="disabled">
                                    <option value="">Mudar Estágio</option>
                                    @foreach ($neg->available_stages as $stage)
                                        <option value="{{ $stage->id }}" @selected($neg->kanban_column_id == $stage->id)>
                                            {{ $stage->title ?? ($stage->name ?? $stage->description) }}
                                        </option>
                                    @endforeach
                                </select>

                                <button type="button"
                                    wire:click="$dispatch('openMarkAsLostModal', { id: {{ $neg->id }} })"
                                    class="btn btn-outline-danger btn-sm d-flex align-items-center">
                                    <i class="fa-solid fa-circle-xmark me-2"></i> Marcar como Perdido
                                </button>
                            </div>
                        </div>
                    @else
                        <div
                            class="d-flex flex-column justify-content-md-between align-items-center mt-3 pt-2 border-top border-secondary gap-3">
                            <div class="small text-muted w-full d-flex">
                                <i class="fa-solid fa-user me-1"></i> {{ $neg->user->name ?? 'Sem responsável' }}
                                <i class="fa-solid fa-calendar ms-3 me-1"></i> {{ $neg->created_at->format('d/m/Y') }}
                            </div>

                            <div class="w-full p-2 lost-negotiation-card d-flex flex-column">
                                <span>Motivo da Perda: {{ $neg->lost_reason_negotiation->description }}</span>
                                @if ($neg->lost_notes)
                                    <span style="color: #bc3838;">Notas: {{ $neg->lost_notes }}</span>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        @endforeach

        @if ($negotiations->isEmpty())
            <div class="text-center py-4 border border-dashed border-secondary rounded">
                <p class="text-muted mb-0">Nenhum negócio encontrado para este contato.</p>
            </div>
        @endif
    </div>

    <livewire:mark-as-lost-negotiation>
        @teleport('body')
            <livewire:contacts.edit-negotiation />
        @endteleport
</div>
@script
    <script>
        $wire.on('trigger-show-modal-mark-as-lost-negotiation', () => {
            const element = document.getElementById('modalMarkAsLostNegotiation');

            let myModal = bootstrap.Modal.getInstance(element);
            if (!myModal) {
                myModal = new bootstrap.Modal(element);
            }
            myModal.show();
        });
    </script>
@endscript
