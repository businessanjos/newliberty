<div class="card card-pipeline">
    <div class="card-body">
        <div wire:loading>
            <p>Vendas <i class="ml-2 fa-solid fa-sack-dollar ms-2"></i></p>
            <h2 class="fw-bold mt-2">
                Carregando
                <span class="col-12" wire:loading>
                    <x-loading.spinner wire:loading.class='rotate-show' />
                </span>
            </h2>
            <p>Aguarde</p>
        </div>
        <div wire:loading.remove>
            <div class="d-flex align-items-center justify-content-start mb-2">
                <i class="fa-sharp fa-solid fa-sack-dollar d-inline-flex justify-content-center align-items-center 
                mobile-hidden text-white rounded" style="width:20px; height:20px;"></i>
                <i class="fa-sharp fa-solid fa-sack-dollar d-inline-flex justify-content-center align-items-center 
                fa-xl desktop-hidden text-white rounded" style="width:20px; height:20px;"></i>
                <p class="ml-2 mb-0">Vendas</p>
            </div>
            <div>
                <h1 class="fw-bold mt-2">{{ $totalConversion }}</h1>
                <p class="text-nowrap" >{{ $totalConversionRate }}% Conversão</p>
            </div>
        </div>
    </div>
</div>