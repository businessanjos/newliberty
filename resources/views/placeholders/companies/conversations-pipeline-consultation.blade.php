<div class="card card-pipeline">
    <div class="card-body">
        <div class="d-flex align-items-center justify-content-start mb-2">
            <i class="fa-sharp fa-solid fa-user-group d-inline-flex justify-content-center align-items-center 
            mobile-hidden bg-ryko text-white rounded" style="width:20px; height:20px;"></i>
            <i class="fa-sharp fa-solid fa-user-group d-inline-flex justify-content-center align-items-center 
            fa-xl desktop-hidden bg-ryko text-white rounded" style="width:20px; height:20px;"></i>
            <p class="ml-2 mb-0">{{ $nameCard == 'Automotivo' ? 'Visitas' : 'Consultas' }} </p>
        </div>
        <div>
            <h2 class="fw-bold mt-2">
                <span wire:loading>
                    <x-loading.spinner wire:loading.class='rotate-show' />
                </span>
                Carregando
            </h2>
            <p class="text-nowrap">Aguarde</p>
        </div>
    </div>
</div>
