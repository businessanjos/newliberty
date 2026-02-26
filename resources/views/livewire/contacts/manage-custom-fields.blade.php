<div>
    <form wire:submit.prevent="save">
        <h3>Contatos - Campos personalizados </h3>

        @if (session()->has('message'))
            <div style="color: green;">{{ session('message') }}</div>
        @endif
        <div class="row">
            <div class="col-6">
                <label for="label">Label (Nome do Campo):</label>
                <input type="text" class="form-control" id="label" wire:model="label">
                @error('label') <span style="color: red;">{{ $message }}</span> @enderror
            </div>

            <div class="col-6">
                <label for="type">Tipo do Campo:</label>
                <select id="type" class="form-control" wire:model.live="type">
                    @foreach($fieldTypes as $key => $value)
                        <option value="{{ $key }}">{{ $value }}</option>
                    @endforeach
                </select>
                @error('type') <span style="color: red;">{{ $message }}</span> @enderror
            </div>
        </div>
        
        @if ($type === 'select')
            <div style="margin-top: 10px; border: 1px solid #ccc; padding: 10px;">
                <strong>Opções (uma por linha):</strong>
                <br>
                <textarea 
                    class="form-control"
                    wire:model="optionsString" 
                    rows="5" 
                    placeholder="Opção 1&#10;Opção 2&#10;Opção 3">
                </textarea>
                @error('optionsString') <span style="color: red;">{{ $message }}</span> @enderror
            </div>
        @endif
        <div class="d-flex justify-content-end">
            <button type="submit" class="btn btn-primary" style="margin-top: 15px;"><i class="fa-solid fa-floppy-disk me-1"></i> Salvar</button>
        </div>
    </form>

    <hr style="margin: 30px 0;">

    <h3>Campos Personalizados Existentes</h3>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Label</th>
                <th>Tipo</th>
                <th>Opções</th>
            </tr>
        </thead>
        <tbody>
            @forelse($customFields as $field)
                <tr>
                    <td>{{ $field->label }}</td>
                    <td>{{ $fieldTypes[$field->type] ?? $field->type }}</td>
                    <td>
                        @if($field->type === 'select' && !empty($field->options))
                            {{ implode(', ', $field->options) }}
                        @else
                            N/A
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3">Nenhum campo personalizado criado ainda.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>