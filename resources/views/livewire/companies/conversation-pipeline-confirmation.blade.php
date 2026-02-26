<div class="card card-pipeline">
    <div class="card-body">
        <div wire:loading >
            <div class="d-flex align-items-center justify-content-start mb-2">
                <i class="fa-sharp fa-regular fa-calendar-check d-inline-flex justify-content-center align-items-center 
                mobile-hidden bg-ryko text-white rounded" style="width:20px; height:20px;"></i>
                <i class="fa-sharp fa-regular fa-calendar-check d-inline-flex justify-content-center align-items-center 
                fa-xl ms-2 desktop-hidden bg-ryko text-white rounded" style="width:20px; height:20px;"></i>
                 <p class="ml-2 mb-0">Confirmações </p>
            </div>
            <div>
                <h2 class="fw-bold mt-2">
                    <span wire:loading>
                        <x-loading.spinner wire:loading.class='rotate-show' />
                    </span>
                    Carregando
                </h2>
                <p>Aguarde</p>
            </div>
        </div>

        <div wire:loading.remove>
            <div class="d-flex align-items-center justify-content-start mb-2">
                <i class="fa-sharp fa-regular fa-calendar-check d-inline-flex justify-content-center align-items-center 
                mobile-hidden bg-ryko text-white rounded" style="width:20px; height:20px;"></i>
                <i class="fa-sharp fa-regular fa-calendar-check d-inline-flex justify-content-center align-items-center 
                fa-xl desktop-hidden bg-ryko text-white rounded" style="width:20px; height:20px;"></i>
                <p class="ml-2 mb-0">Confirmações</p>
            </div>
            <div>
                <h1 class="fw-bold mt-2">{{ $totalConversion }}</h1>
                 <p class="text-nowrap" >{{ $totalConversionRate }}% Conversão</p>
            </div>
        </div>
    </div>
</div>