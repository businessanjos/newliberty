<div class="col-md-12 col-lg-12 col-sm-12 mb-4">
    <div class="card card-pipeline">
        <div class="card-body ">
            <div wire:loading>
                <div class="row align-items-baseline justify-content-between">
                    <h4 class="col-10">Score Alto </h4>
                    <span class="col-12" wire:loading>
                        <x-loading.spinner wire:loading.class='rotate-show' />
                    </span>
                </div>
                <h2 class="fw-bold mt-2 text-nowrap">
                    Carregando
                </h2>
                <p class="text-nowrap" style="font-size: 14px;">Score MOSAIC ≥ 80</p>
            </div>

            <div wire:loading.remove>
                <div class="d-flex align-items-center justify-content-start mb-2">
                    <i class="fa-sharp fa-solid fa-arrow-trend-up d-inline-flex justify-content-center align-items-center
                    mobile-hidden rounded" style="width:20px; height:20px;"></i>
                    <i class="fa-sharp fa-solid fa-arrow-trend-up d-inline-flex justify-content-center align-items-center
                    fa-xl desktop-hidden rounded" style="width:20px; height:20px;"></i>
                    <h4 class="ml-2 mb-0">Score Alto</h4>

                </div>
                <div>
                    <h1 class="fw-bold mt-2 text-nowrap">
                        {{ $scoreHigh }}
                    </h1>
                    <p class="text-nowrap font-custom">MOSAIC ≥ 80</p>
                </div>
            </div>
        </div>
    </div>
</div>
