<div>
    {{-- Mensagens de sessão --}}
    @if (session()->has('message'))
    <div class="alert alert-success mt-3">{{ session('message') }}</div>
    @endif

    @if (session()->has('error'))
    <div class="alert alert-danger mt-3">{{ session('error') }}</div>
    @endif

    <div class="row">
        @foreach ($customFields as $customField)
            <div class="col-6 mb-3">
                <label for="customField-{{ $customField->id }}">{{ $customField->label }}</label>

                @switch($customField->type)
                    @case('text')
                        <input type="text" class="form-control" wire:model="customFieldValues.{{ $customField->id }}">
                    @break

                    @case('textarea')
                        <textarea class="form-control" wire:model="customFieldValues.{{ $customField->id }}"></textarea>
                    @break

                    @case('number')
                        <input type="number" class="form-control" wire:model="customFieldValues.{{ $customField->id }}">
                    @break

                    @case('date')
                        <input type="date" class="form-control" wire:model="customFieldValues.{{ $customField->id }}">
                    @break

                    @case('select')
                        <select class="form-control" wire:model="customFieldValues.{{ $customField->id }}">
                            <option value="">Selecione...</option>
                            @foreach ($customField->options ?? [] as $option)
                                <option value="{{ $option }}">{{ $option }}</option>
                            @endforeach
                        </select>
                    @break
                @endswitch
            </div>
        @endforeach
    </div>

</div>
