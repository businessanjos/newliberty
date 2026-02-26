<div class="container-fluid p-4 rounded shadow-sm ">
    @if (session()->has('success'))
        <div class="alert alert-success">
            <strong> {{ session('success') }} </strong>
        </div>
    @endif
    <div class="mb-4">
        <h1 class="fw-bold mb-1">Distribuir Leads</h1>
        <p class="text-muted ">Distribua leads manualmente ou automaticamente entre os membros da equipe</p>
    </div>

    <div class="mb-4">
        <livewire:ia.leads-distribution.type-distribution wire:model.live='distribution_type' :$company />
    </div>

    @if($distribution_type == 'manual')
        <livewire:ia.leads-distribution.select-atendance key='manual' :$company />
    @endif 

    @if($distribution_type == 'automatic')
        <div class="text-end mt-4">
            <button type="button" class="btn bg-ryko text-white fw-semibold"
                    wire:click="distributeLeadsAutomatic" wire:loading.attr="disabled">
                <span wire:loading.remove wire:target="distributeLeadsAutomatic">
                    <i class="fa-solid fa-floppy-disk me-1"></i> Salvar 
                </span>
                <span wire:loading wire:target="distributeLeadsAutomatic">
                    Distribuindo...
                </span>
            </button>
        </div>
    @endif
</div>