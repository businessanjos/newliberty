<div>
    <form wire:submit.prevent="saveConfig">
        <div class="row">
            <div class="col-md-4 mb-3">
                <label for="type" class="form-label">Tipo</label>
                <select wire:model.live="type" id="type" class="form-control">
                    <option value="">Selecione</option>
                    <option value="confirmation">Confirmação</option>
                    <option value="reminder">Lembrete</option>
                </select>
                @error('type') <span class="text-danger">{{ $message }}</span> @enderror
            </div>

            <div class="col-md-4 mb-3">
                <label for="templateId" class="form-label">Template</label>
                <select wire:model="templateId" id="templateId" class="form-control">
                    <option value="">Selecione um template</option>
                    @foreach($templates as $template)
                        <option value="{{ $template->id }}">{{ $template->description }}</option>
                    @endforeach
                </select>
                @error('templateId') <span class="text-danger">{{ $message }}</span> @enderror
            </div>

            <div class="col-md-2 mb-3">
                <label class="form-label">Dias</label>
                <input type="number" wire:model="days" class="form-control" min="0">
                @error('days') <span class="text-danger">{{ $message }}</span> @enderror
            </div>
            <div class="col-md-2 mb-3">
                <label class="form-label">Hora e Minutos</label>
                <input type="time" wire:model="timeInput" class="form-control" step="60">
                @error('timeInput') <span class="text-danger">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="d-flex justify-content-end mt-4">
            <a href="{{ route('notifications-templates.index') }}" class="btn btn-secondary me-2"> Voltar</a>
            <button type="submit" class="btn btn-primary">
                <i class="fa-solid fa-floppy-disk me-1"></i>
                Salvar
            </button>
        </div>
    </form>

    @if(session()->has('success'))
        <div class="alert alert-success mt-3">{{ session('success') }}</div>
    @endif

    @if(session()->has('error'))
        <div class="alert alert-danger mt-3">{{ session('error') }}</div>
    @endif
</div>