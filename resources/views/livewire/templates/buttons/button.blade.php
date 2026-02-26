<div class="mt-3" x-data="{typeBtn: $wire.entangle('button.type')}">
    <div class="row m-0 justify-content-center position-relative">
        <!-- Tipo -->
        <div :class="typeBtn == 'URL' ? 'col-3' : 'col-6'" x-cloak x-transition>
            <label for="button.type.{{$index}}">Tipo</label>
            <select
                class="form-control @error("button.{$index}.type") is-invalid @enderror"
                name="button[{{$index}}][type]"
                id="button.type.{{$index}}"
                wire:model="button.type"
                x-model="typeBtn"
            >
                @foreach ($types as $type)
                    <option value="{{$type->value}}">{{$type->value}}</option>
                @endforeach
            </select>
            @error("button.{$index}.type")
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Texto -->
        <div :class="typeBtn == 'URL' ? 'col-5' : 'col-6'" x-cloak x-transition>
            <label for="button.text.{{$index}}">Texto</label>
            <input
                class="form-control @error("button.{$index}.text") is-invalid @enderror"
                type="text"
                name="button[{{$index}}][text]"
                id="button.text.{{$index}}"
                wire:model="button.text"
                maxlength="25"
            >
            @error("button.{$index}.text")
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- URL -->
        <div :class="typeBtn == 'URL' ? 'col-4' : 'col-6'" x-show="typeBtn == 'URL'" x-transition x-cloak>
            <label for="button.url.{{$index}}">URL</label>
            <input
                class="form-control @error("button.{$index}.url") is-invalid @enderror"
                type="text"
                name="button[{{$index}}][url]"
                id="button.url.{{$index}}"
                wire:model="button.url"
            >
            @error("button.{$index}.url")
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Botão de remover -->
        <div class="position-absolute" style="cursor:pointer; color: #c89d52; right: 0px; top: 0;" wire:click='$parent.removeButton({{$index}})'>
            <i class="ni ni-fat-remove" style="font-size:2rem;"></i>
        </div>
    </div>
</div>
