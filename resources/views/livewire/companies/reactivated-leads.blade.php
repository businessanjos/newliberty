<div class="col-md-3 col-lg-3 mb-4">
    <div class="card-pipeline custom-card-flowbit-blue card-body inset-0 bg-gradient-to-br from-blue-100 to-transparent dark:from-blue-900 dark:to-transparent left-0">
        <div wire:loading>
            <p>Leads Reativados <i class="ml-2 fa-solid fa-calendar-day ms-2"></i></p>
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
                <i class="bi bi-activity  d-inline-flex justify-content-center align-items-center 
                mobile-hidden text-green rounded" style="width:20px; height:20px;"></i>
                <i class="bi bi-activity  d-inline-flex justify-content-center align-items-center 
                fa-xl  desktop-hidden text-green rounded" style="width:20px; height:20px;"></i>
                <p class="ml-2 mb-0">Leads reativados</p>
            </div>
            <div>
                <h1 class="fw-bold mt-2">{{ $validContacts }}</h1>
                <p class="text-nowrap"> Todos os tipos</p>
            </div>
        </div>
    </div>
</div>
