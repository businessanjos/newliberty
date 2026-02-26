<div class="row mb-3">
    <div class="col-6 d-flex align-items-end">
        <h3 class="required"> <b>Telefones </b></h3>
    </div>
    <div class="col-6 d-flex justify-content-end mb-2">
        <button class="btn btn-sm btn-outline-ryko" wire:click="addPhone()">
            <i class="fa fa-plus"></i>
        </button>
    </div>
    @if ($phones)
        @foreach ($phones as $phone)
            <div class="col-12 row mr-0 ml-0 p-0 mb-3">
                <div class="@if(sizeof($phones) != 1) col-5 @else col-6 @endif">
                    <select 
                        class="form-control" 
                        wire:model.live="phones.{{ $loop->index }}.type">
                        <option value="2">Whatsapp</option>
                        <option value="1">Telefone Fixo</option>
                    </select>
                </div>
                <div class="col-6">
                    <input 
                        type="text" 
                        wire:model="phones.{{ $loop->index }}.phone" 
                        x-mask="(99) 99999-9999" 
                        placeholder="(99) 99999-9999" 
                        class="form-control"
                        maxlength="15">
                        @error('basicData.phones.*') <small class="text-danger">{{ $message }}</small> @enderror
                </div>
                @if(sizeof($phones) != 1)
                <div 
                    class="col-1 d-flex justify-content-center align-items-center"
                    style="font-size: 1rem">
                    <button class="btn btn-sm btn-outline-ryko" wire:click="removePhone({{ $loop->index }})">
                        <i class="fa fa-remove"></i>
                    </button>
                </div>
                @endif
            </div>
        @endforeach
    @endif
</div>
