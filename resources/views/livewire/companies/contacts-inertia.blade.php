<div class="col-md-12 col-lg-12 mb-4">
    <div class="card-pipeline custom-card-flowbit-danger card-body inset-0 bg-gradient-to-br from-red-400 to-red-700 dark:from-red-800 dark:to-red-900 dark:to-transparent left-0">

        <div wire:loading>
            <p>Leads Perdidos <i class="ml-2 fa-sharp fa-regular fa-comment ms-2"></i></p>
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
                {{-- <i class="fa-sharp fa-solid fa-circle-exclamation d-inline-flex justify-content-center align-items-center
                mobile-hidden text-danger rounded" style="width:20px; height:20px;"></i>
                <i class="fa-sharp fa-solid fa-circle-exclamation d-inline-flex justify-content-center align-items-center
                fa-xl  desktop-hidden text-danger rounded" style="width:20px; height:20px;"></i> --}}
                <p class="ml-2 mb-0">Leads Perdidos</p>
            </div>
            <div>
                <h1 class="fw-bold mt-2 text-danger fs-1" >{{ $contactsInertia }}</h1>
                <p class="text-nowrap">Sem conversão</p>
            </div>
        </div>
    </div>
</div>
