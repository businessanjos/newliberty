<div class="row mb-3">
    <div class="col-6 d-flex align-items-end">
        <h3> <b>Emails </b></h3>
    </div>
    <div class="col-6 d-flex justify-content-end mb-2">
        <button class="btn btn-sm btn-outline-ryko" wire:click="addEmail()">
            <i class="fa fa-plus"></i>
        </button>
    </div>
    @foreach ($emails ?? [] as $email)

        <div class="col-12 row mr-0 ml-0 p-0 mb-3">
            <div class="@if(sizeof($emails) != 1) col-5 @else col-6 @endif">
                <select 
                    class="form-control" 
                    wire:model.live="emails.{{ $loop->index }}.type"
                    >
                    <option value="1">Pessoal</option>
                    <option value="2">Trabalho</option>
                    <option value="3">Outro</option>
                </select>
            </div>
            <div class="col-6">
                <input 
                    type="email" 
                    wire:model="emails.{{ $loop->index }}.email" 
                    placeholder="example@ex.com" 
                    class="form-control">
            </div>
            @if(sizeof($emails) != 1)
            <div 
                class="col-1 d-flex justify-content-center align-items-center"
                style="font-size: 1rem">
                <button class="btn btn-sm btn-outline-ryko" wire:click="removeEmail({{ $loop->index }})">
                    <i class="fa fa-remove"></i>
                </button>
            </div>
            @endif
        </div>
    @endforeach
</div>
