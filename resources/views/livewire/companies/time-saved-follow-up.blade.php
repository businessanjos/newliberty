<div class="col-md-12 col-lg-12 col-sm-12 mb-4">
    <div class="card">
        <div class="card-body card-pipeline custom-card-flowbit-green">
            <div wire:loading>
                <div class="row align-items-baseline justify-content-between">
                    <p class="col-10">Tempo economizado no follow-up com a Liberty. </p>
                    <div class="p-0 col-2">
                        <i class="ml-2 fa-regular fa-clock ms-2"></i>
                    </div>
                </div>
                <h2 class="fw-bold mt-2 text-nowrap">
                    Carregando
                </h2>
            </div>

            <div wire:loading.remove>
                <div class="d-flex align-items-center justify-content-start mb-2">
                    <i class="fa-sharp fa-regular fa-clock fa-xl d-inline-flex justify-content-center align-items-center
                    mobile-hidden text-green rounded" style="width:20px; height:20px;"></i>
                    <i class="fa-sharp fa-regular fa-clock d-inline-flex justify-content-center align-items-center
                    fa-xl  desktop-hidden text-green rounded" style="width:20px; height:20px;"></i>
                    <h2 class="ml-2 mb-0">Tempo economizado no follow-up com a Liberty.</h2>
                </div>
                <div>
                    <h1 class="fw-bold mt-2 text-nowrap text-saved-follow">{{ $time }}</h1>
                </div>
            </div>
        </div>
    </div>
</div>
