<div class="border-top pt-3 mt-3">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <strong class="text-secondary small">
            @if ($message->status == 1)
                <span class="text-success">Ativa</span>
            @else
                <span class="text-danger">Pausada</span>
            @endif
        </strong>
        <div class="d-flex gap-2">
            <button
                wire:click="$parent.activeDeactiveMessage({{ $message->id }})"
                class="btn btn-sm btn-outline-light">
                @if ($message->status == 1)
                    <i class="fa-solid fa-pause" title="Pausar"></i>
                @else
                    <i class="fa-solid fa-play" title="Ativar"></i>
                @endif
            </button>
            <button class="btn btn-sm btn-outline-danger" wire:click="deleteMessage">
                <i class="fa-solid fa-trash" title="Excluir"></i>
            </button>
        </div>
    </div>

    <div class="mb-2">
        <label class="form-label fw-semibold small">Conteúdo da Mensagem:</label>
        <div class="row">
            <div class="col-3">
                <select
                    class="form-control"
                    wire:model.live="channel_id">
                    <option value="">Selecione a mensagem</option>
                    @foreach ($channels as $channel)
                        <option value="{{ $channel->id }}">
                            {{ \Illuminate\Support\Str::limit($channel->description, 50) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-9">
                <select
                    class="form-control"
                    wire:model.live="followMessage"
                    wire:change="$parent.updateMessageMedia({{ $message->id }}, {{$channel_id}})">
                    <option value="">Selecione a mensagem</option>
                    @foreach ($this->templates as $template)
                        <option value="{{ $template->id }}">
                            {{ \Illuminate\Support\Str::limit($template->description, 70) }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>
</div>
