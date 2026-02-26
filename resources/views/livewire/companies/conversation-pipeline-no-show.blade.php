<div class="card">
    <div class="card-body card-pipeline">
        <div wire:loading>
            <p><i class="fa-sharp fa-solid fa-user-xmark ms-2"></i> No-Show</p>
            <h2 class="fw-bold mt-2">
                <span wire:loading>
                    <x-loading.spinner wire:loading.class='rotate-show' />
                </span>
                Carregando
            </h2>
            <p>Aguarde</p>
        </div>
        <div wire:loading.remove>
            <div class="d-flex align-items-center justify-content-start mb-2">
                <i class="fa-sharp fa-solid fa-user-xmark d-inline-flex justify-content-center align-items-center 
                mobile-hidden bg-danger text-white rounded" style="width:20px; height:20px;"></i>
                <i class="fa-sharp fa-solid fa-user-xmark d-inline-flex justify-content-center align-items-center 
                fa-xl desktop-hidden bg-danger text-white rounded" style="width:20px; height:20px;"></i>
                <p class="ml-2 mb-0">No-Show</p>
            </div>
            <div>
                <h1 class="fw-bold mt-2">{{ $totalConversion }}</h1>
                <p class="text-nowrap" >{{ $totalConversionRate }}% Conversão</p>
            </div>
        </div>
    </div>
</div>