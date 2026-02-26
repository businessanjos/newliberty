<div class="col-md-12 col-lg-12 col-sm-12 mb-4">
    <div class="card card-pipeline">
        <div class="card-body bg-custom-warning-subtle">

            <div wire:loading>
                <div class="row align-items-baseline justify-content-between">
                    <p class="col-10">Tempo economizado por utilizar a Liberty. </p>
                    <div class="p-0 col-2">
                        <i class="ml-2 fa-solid fa-clock ms-2"></i>
                    </div>
                </div>
                <h2 class="fw-bold mt-2 text-nowrap">
                    Carregando
                </h2>
            </div>

            <div wire:loading.remove>
                <div class="d-flex align-items-center justify-content-start mb-2">
                    <i class="fa-sharp fa-regular fa-clock d-inline-flex fa-xl justify-content-center align-items-center 
                    mobile-hidden color-ryko rounded" style="width:20px; height:20px;"></i>
                    <i class="fa-sharp fa-regular fa-clock d-inline-flex justify-content-center align-items-center 
                    fa-xl desktop-hidden color-ryko rounded" style="width:20px; height:20px;"></i>
                    <h1 class="ml-2 mb-0">Tempo Economizado por utilizar a Liberty</h1>
                </div>
                <div>
                    <h1 class="fw-bold mt-2 text-nowrap color-ryko">
                         {{ $time }}
                    </h1>
                    <p>Automatização e otimização de processos</p>
                </div>
            </div>
        </div>
    </div>
</div>
