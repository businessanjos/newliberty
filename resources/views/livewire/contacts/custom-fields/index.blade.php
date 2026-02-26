<div>
    <div class="row">

        <div class="col-md-12 d-flex justify-content-between">
            <h1>Campos personalizados</h1>
        </div>
        <div class="col-md-6 d-flex justify-content-between mt-3 mb-3">
            <input
                class="form-control "
                wire:model.live="search"
                type="search"
                placeholder="Pesquisar pela label">
        </div>

        <div class="col-md-6 d-flex justify-content-end mt-3 mb-3">
            <a href="{{ route('custom-fields.create') }}" class="btn btn-icon btn-primary btn-wave" data-bs-toggle="tooltip"
                data-bs-placement="top" title="Cadastrar Campo Personalizado">
                <i class='fa-solid fa-plus fa-xl'></i>
            </a>
        </div>

        @if (session()->has('message'))
            <div class="alert alert-success mt-3">{{ session('message') }}</div>
        @endif

        <div class="table-responsive">
            <table class="table align-items-center ">
                <thead>
                    <tr>
                        <th>Label</th>
                        <th>Tipo</th>
                        <th>Opções</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($customFields as $field)
                    <tr>
                        <td>{{ $field->label }}</td>
                        <td>{{ $field->formatted_type }}</td>
                        <td>
                            @if($field->type === 'select' && !empty($field->options))
                                {{ implode(', ', is_array($field->options) ? $field->options : explode("\n", $field->options)) }}
                            @else
                            N/A
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('custom-fields.edit', $field->id) }}" class="btn btn-sm btn-outline-light">
                                <i class="fa-solid fa-pen"></i>
                            </a>
                            <button wire:click="delete({{ $field->id }})" class="btn btn-sm btn-outline-danger">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4">Nenhum campo personalizado criado ainda.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
            {{ $customFields->links() }}
        </div>
    </div>
</div>
