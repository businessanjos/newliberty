<div>
    <form wire:submit.prevent="update">
    @if(session()->has('success'))
        <div class="alert alert-success mt-3">{{ session('success') }}</div>
    @endif

    @if(session()->has('error'))
        <div class="alert alert-danger mt-3">{{ session('error') }}</div>
    @endif
        <div class="row">
            <div class="col-md-12 mb-3">
                <label for="type" class="form-label">Nome</label>
                <input type="text" class="form-control" wire:model="name">
            </div>
        </div>

        <div class="d-flex justify-content-end mt-4">
            <a href="{{ route('kanban-board.index') }}" class="btn btn-secondary"> Voltar</a>
            <button type="submit" class="btn btn-primary">
                <i class="fa-solid fa-floppy-disk me-1"></i>
                Salvar
            </button>
        </div>
    </form>
    
</div>
