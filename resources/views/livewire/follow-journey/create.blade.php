<div>
    @if (session()->has('message'))
    <div class="alert alert-success alert-dismissible fade show" role="alert" x-data="{ show: true }"
        x-init="setTimeout(() => show = false, 3000)" x-show="show">
        {{ session('message') }}
    </div>
    @endif

    <div class="card shadow-sm p-4 mb-4 border-0">
        <div class="row">
            <div class="col-12">
                <h1 class="mb-4 fw-bold">
                    {{ Route::is('journeys.create') ? 'Criar Jornada' : 'Editar Jornada:' }}
                    {{ isset($journey) ? $journey->title : '' }}
                </h1>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Título da jornada</label>
                <input
                    type="text"
                    class="form-control"
                    wire:model="journeyTitle"
                    placeholder="Digite o título da jornada">
                @error('journeyTitle')
                    <span class="text-danger small">
                        {{ $message }}
                    </span>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="fw-semibold">Etapa do Pipeline</label>
                <i class="fa fa-question-circle" title="Etapa do Pipeline é opcional, somente selecione caso queira que a mensagem seja direcionado para uma etapa específica do pipeline."></i>
                <select class="form-control" wire:model="kanbanList">
                    <option value="">Todos</option>
                    @foreach($kanbanLists as $list)
                        <option value="{{ $list->id }}">{{ $list->title }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6 mt-3 tagsJourney" wire:ignore x-data="{
                    globalTags: @entangle('globalTags').live
                }" x-init="
                    $nextTick(() => {
                        let select = $('.js-example-basic-multiple');
                        select.select2({ width: '100%', placeholder: 'Selecione as etiquetas globais', allowClear: true });
                        select.val(globalTags).trigger('change.select2');
                        select.on('change', function() { globalTags = $(this).val(); });
                        $watch('globalTags', (value) => { select.val(value).trigger('change.select2'); });
                        $('.select2-selection--multiple').css('min-height', '50px');
                    });
                ">
                <label class="fw-semibold">Etiquetas</label>
                <i class="fa fa-question-circle" title="Etiquetas é opcional, somente selecione caso queira que a mensagem seja direcionado para os leads que possuem essas etiquetas."></i>
                <select multiple class="form-control js-example-basic-multiple">
                    @foreach($tags as $tag)
                        <option value="{{ $tag->id }}">{{ $tag->name }}</option>
                    @endforeach
                </select>
                <small class="text-muted">Estas etiquetas serão aplicadas a todas as sequências</small>
            </div>

            <div class="col-md-6 mt-3">
                <label class="fw-semibold">Etapa do Pipeline (Kanban Personalizado)</label>
                <i class="fa fa-question-circle" title="Etapa do Pipeline (Kanban Personalizado) é opcional, somente selecione caso queira que a mensagem seja direcionado para uma etapa específica do pipeline."></i>
                <select class="form-control" wire:model="kanbanColumnList">
                    <option value="">Todos</option>
                    @foreach($kanbanColumnLists as $list)
                        <option value="{{ $list->id }}">{{ $list->description }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>

    <h4 class="mb-3 text-secondary fw-semibold">Adicionar Sequência</h4>
    <div class="card shadow-sm p-4 mb-4 border-0">
        <div class="row g-3 align-items-end">
            <div class="col-md-1">
                <label class="form-label fw-semibold">Dias</label>
                <input type="number" class="form-control" wire:model="quantity_days" min="0" placeholder="0">
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold">Hora</label>
                <input type="time" class="form-control" wire:model="time">
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold">Canal</label>
                <select class="form-control" wire:model.live="channel_id" x-on:change="$wire.template_id = ''">
                    <option value="">Selecione um canal</option>
                    @foreach($channels as $channel)
                        <option value="{{ $channel->id }}">
                            {{ \Illuminate\Support\Str::limit($channel->description, 50) }}</option>
                    @endforeach
                </select>
                @error('channel_id') <span class="text-danger small">{{ $message }}</span> @enderror
            </div>
            <div class="col-md-3">
                <div x-cloak x-show="$wire.channel_id">
                    <label class="form-label fw-semibold">Mensagem</label>
                    <select class="form-control" wire:model="template_id">
                        <option value="">Selecione uma mensagem</option>
                        @forelse ($this->templates as $template)
                            <option value="{{ $template->id }}">
                                {{ \Illuminate\Support\Str::limit($template->description, 50) }}</option>
                        @empty
                        @endforelse
                    </select>
                    @error('template_id') <span class="text-danger small">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="col-md-2">
                <button class="btn btn-success w-100 py-2 fw-semibold d-flex align-items-center justify-content-center"
                    wire:click="saveMessage">
                    <i class="bi bi-plus-circle me-2"></i> Adicionar
                </button>
            </div>

            <div class="col-md-2">
                <a href="{{route('templates.create')}}" class="btn btn-primary w-100 py-2 fw-semibold d-flex align-items-center justify-content-center">
                    <i class="bi bi-plus-circle me-2"></i> Criar Mensagem
                </a>
            </div>

            @if ($errors->has('error'))
                <div class="alert alert-danger mt-3 mb-0">
                    {{ $errors->first('error') }}
                </div>
            @endif
        </div>

        <div class="card shadow-sm mt-4 border-0">
            <h5 class="mb-3 text-secondary fw-semibold">Sequências da Jornada</h5>

            @if($journey && $journey->followUpMessages->count())
            @php $sequenceCounter = 0; @endphp
            @foreach($groupedMessages as $time => $messagesInGroup)
            @php $sequenceCounter++; @endphp
            <div class="border p-3 mb-3 rounded position-relative" wire:key="sequence-group-{{ $time }}">
                {{-- CABEÇALHO DA SEQUÊNCIA (GRUPO) --}}
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <strong class="text-primary">Sequência {{ $sequenceCounter }}</strong>
                        <p class="mb-1 small text-muted">
                            Enviar após:
                            <span>
                                {{ \Carbon\CarbonInterval::minutes($time)->cascade()->forHumans() }}
                            </span>
                        </p>
                    </div>
                </div>

                @foreach($messagesInGroup as $message)
                    <livewire:follow-journey.msg-content
                        :key="$message->id"
                        wire:model.live="messageMedia.{{ $message->id }}"
                        :$message />
                @endforeach

                {{-- ÁREA PARA ADICIONAR NOVA MENSAGEM AO GRUPO --}}
                <div class="mt-3">
                    @if($addingMessageToTime === $time)
                    <div class="p-3 rounded row" style="border: 1px solid #ccc">
                        <h6 class="fw-semibold">Adicionar nova mensagem a esta sequência</h6>
                        <div class="col-3">
                            <select class="form-control" wire:model.live="channel_id_sequence">
                                <option value="">Selecione um canal</option>
                                @foreach($channels as $channel)
                                    <option value="{{ $channel->id }}">
                                        {{ \Illuminate\Support\Str::limit($channel->description, 50) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-9">
                            <div x-cloak x-show="$wire.channel_id_sequence">
                                <select class="form-control" wire:model="newMediaIdForSequence">
                                    <option value="">Selecione a nova mensagem</option>
                                    @foreach($this->templatesSequence as $template)
                                        <option value="{{ $template->id }}">
                                            {{ \Illuminate\Support\Str::limit($template->description, 70) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        @if(session()->has('error-sequence'))
                            <small class="text-danger">{{ session('error-sequence') }}</small>
                        @endif
                        <div class="d-flex gap-2 mt-3">
                            <button class="btn btn-success btn-sm"
                                wire:click="saveMessageToExistingSequence">Salvar</button>
                            <button class="btn btn-secondary btn-sm" wire:click="cancelAddingMessage">Cancelar</button>
                        </div>
                    </div>
                    @else
                    <button class="btn btn-sm btn-outline-primary"
                        wire:click="startAddingMessageToSequence({{ $time }})">
                        <i class="bi bi-plus-circle"></i> Adicionar mensagem a esta sequência
                    </button>
                    @endif
                </div>
            </div>
            @endforeach

            @else
            <div class="text-center py-3 text-muted">
                <i class="bi bi-inbox display-3 d-block mb-2"></i>
                <p>Nenhuma sequência cadastrada. Adicione a primeira sequência acima.</p>
            </div>
            @endif
            <div class="d-flex justify-content-end mt-4">
                <a href="{{ route('follow-up-rule.create', ['tab' => 'rules_medias']) }}"
                    class="btn btn-outline-primary mb-4">
                    <i class="bi bi-arrow-left me-1"></i> Voltar
                </a>
                <button class="btn btn-outline-success mb-4" wire:click="saveJourney">
                    <i class="bi bi-save me-1"></i> Salvar Jornada
                </button>
            </div>
        </div>

        @if ($journeyId)
        <div class="mt-4">
            <h1> Visualização da Jornada</h1>
            <div class="card shadow-sm p-4 border-0">
                <h5 class="mb-3 text-secondary fw-semibold">Análise da Jornada</h5>
                <div class="row">
                    <div class="col-md-4">
                        <p class="mb-1">Total de Mensagens: <span
                                class="fw-semibold">{{ $journey->followUpMessages->count() }}</span></p>
                    </div>
                    <div class="col-md-4">
                        <p class="mb-1">
                            Duração Total: <span class="fw-semibold">
                                @php
                                $maxTime = $journey->followUpMessages->max('time');
                                @endphp
                                <span>
                                    {{ floor($maxTime / 1440) }} dia(s)
                                    @if(($maxTime % 1440) > 0)
                                    e {{ ($maxTime % 1440) }} minutos
                                    @endif
                                </span>
                            </span>
                        </p>
                    </div>
                    <div class="col-md-4">
                        <p class="mb-1">Etapa do Pipeline: <span
                                class="fw-semibold">{{ $journey->followUpMessages->first()?->followUpByKanbanStatus->first()?->kanbanList?->title ?? 'Sem Etapa' }}</span>
                        </p>
                    </div>
                </div>
            </div>
        </div>
        @endif

        @if ($journeyId)
        <div class="mt-4 mb-3 card shadow-sm p-4 border-0">
            <div class="mb-3 d-flex align-items-center">
                <div class="bg-primary text-white rounded-circle p-2 d-flex align-items-center justify-content-center"
                    style="width: 40px; height: 40px; font-size: 0.9em;">Início</div>
                <div class="ms-3">
                    <div class="fw-bold fs-6 ml-3">Lead entra na jornada</div>
                    <div class="small text-muted ml-3">Pipeline:
                        {{ $kanbanLists->where('id', $kanbanList)->first()->title ?? 'Todos os Pipeline' }}</div>
                    <div class="small text-muted ml-3">Etiquetas:
                        {{ $tagsNames ? implode(', ', $tagsNames) : 'Sem regra por etiquetas ' }}</div>
                </div>
            </div>
            <div class="position-relative" style="border-left: 2px solid #e0e0e0; margin-left: 20px;">
                @if($journey && $journey->followUpMessages->count())
                    @foreach($groupedMessages as $time => $messagesInGroup)
                    <div class="position-relative py-3">
                        <div class="d-flex align-items-start">
                            <div class="bg-white text-dark rounded-circle p-2 d-flex align-items-center justify-content-center"
                                style="width: 40px; height: 40px; font-size: 0.9em; position: absolute; left: -21px; top: 12px; z-index: 1;">
                                {{ \Carbon\CarbonInterval::minutes($time)->cascade()->forHumans(['short' => true]) }}
                            </div>
                            <div class="card p-3 ms-5 flex-grow-1 ml-4" style="border-radius: 10px;">
                                <div class="fw-semibold">
                                    Enviar {{ $messagesInGroup->count() }} mensagem(ns)
                                </div>
                                <div class="small text-muted mb-2">Após
                                    {{ \Carbon\CarbonInterval::minutes($time)->cascade()->forHumans() }}
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                @endif
            </div>
            <div class="d-flex align-items-center mt-3">
                <div class="bg-dark text-white rounded-circle p-2 d-flex align-items-center justify-content-center"
                    style="width: 40px; height: 40px; font-size: 0.9em;">Fim</div>
                <div class="ms-3">
                    <div class="fw-bold fs-6 ml-3">Jornada concluída</div>
                    <div class="small text-muted ml-3">Total: {{ $journey->followUpMessages->count() }} mensagem(s)
                    </div>
                </div>
            </div>
        </div>
        @endif


        <div class="modal modal-xl fade" id="createMessageModal" tabindex="-1" aria-labelledby="createMessageModalLabel"
            aria-hidden="true" wire:ignore.self>
            <div class="modal-dialog ">
                <div class="modal-content" >
                    <div class="modal-header">
                        <h5 class="modal-title" id="createMessageModalLabel">Criar Mensagem</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-12">
                                <label for="message" class="form-label fw-semibold">Descrição</label>
                                <textarea class="form-control" id="message" wire:model="description"
                                    rows="3"></textarea>
                            </div>
                            <div class="col-md-12 mt-3">
                                <label class="form-label fw-semibold">Mensagem</label>
                                <input type="file" class="form-control" id="media"  wire:model="media" accept=".mp4,.mp3,.ogg,.wav,.webm,.png,.jpg,.jpeg,.gif,.pdf,video/mp4,video/webm,audio/mp3,audio/mp4,audio/ogg,audio/wav,image/png,image/jpeg,image/gif,application/pdf" >
                                <span class="mt-2 text-danger">Tamanho máximo permitido 15Mb</span>
                            
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="button" class="btn btn-primary" wire:click="saveNewMessage">Salvar</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@script
<script>
    Livewire.on('close-create-message-modal', () => {
        const modal = bootstrap.Modal.getInstance(document.getElementById('createMessageModal'));
        modal.hide();
    });

</script>

@endscript
