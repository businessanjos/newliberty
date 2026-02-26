<div class="row mb-3">
    <div class="col-6 d-flex align-items-end">
        <h3> <b>Plataforma </b></h3>
    </div>
    <div class="col-6 d-flex justify-content-end mb-2">
        <button class="btn btn-sm btn-outline-ryko" wire:click="addNetwork()">
            <i class="fa fa-plus"></i>
        </button>
    </div>
    @if ($networks)
        @foreach ($networks as $nework)
            <div class="col-12 row mr-0 ml-0 p-0 mb-3">
                <div class="@if(sizeof($networks) != 1) col-5 @else col-6 @endif">
                    <select 
                        class="form-control" 
                        wire:model.live="networks.{{ $loop->index }}.network"
                        >
                        <option value="Instagram">Instagram</option>
                        <option value="Facebook">Facebook</option>
                        <option value="LinkedIn">LinkedIn</option>
                        <option value="Twitter">Twitter/X</option>
                        <option value="TikTok">TikTok</option>
                        <option value="YouTube">YouTube</option>
                        <option value="WebSite">WebSite</option>
                        <option value="Outro">Outro</option>
                    </select>
                </div>
                <div class="col-6">
                    <input 
                        type="text" 
                        wire:model="networks.{{ $loop->index }}.user" 
                        placeholder="@" 
                        class="form-control">
                </div>
                @if(sizeof($networks) != 1)
                <div 
                    class="col-1 d-flex justify-content-center align-items-center"
                    style="font-size: 1rem">
                    <button class="btn btn-sm btn-outline-ryko" wire:click="removeNetwork({{ $loop->index }})">
                        <i class="fa fa-remove"></i>
                    </button>
                </div>
                @endif
            </div>
        @endforeach
    @endif
</div>
