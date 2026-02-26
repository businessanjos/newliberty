<div class="col-md-12 col-lg-12 col-sm-12 mb-4">
    <div class="card card-pipeline">
        <div class="card-body ">

            <div wire:loading>
                <div class="row align-items-baseline justify-content-between">
                    <p class="col-10 text-nowrap">% Conversão </p>
                    <div class="p-0 col-2">
                        <span class="col-12" wire:loading>
                            <x-loading.spinner wire:loading.class='rotate-show' />
                        </span>
                    </div>
                </div>
                <h2 class="fw-bold mt-2 text-nowrap">
                    Carregando
                </h2>
                <p class="text-nowrap" style="font-size: 14px;">Conversão Total</p>
            </div>

            <div wire:loading.remove>
                <div class="d-flex align-items-center justify-content-start mb-2">
                    <i class="fa-sharp fa-solid fa-chart-simple d-inline-flex justify-content-center align-items-center 
                    mobile-hidden color-ryko rounded" style="width:20px; height:20px;"></i>
                    <i class="fa-sharp fa-solid fa-chart-simple d-inline-flex justify-content-center align-items-center 
                    fa-xl desktop-hidden color-ryko rounded" style="width:20px; height:20px;"></i>
                    <h3 class="ml-2 mb-0">% Conversão</h3>
                </div>
                <div>
                    <h1 class="fw-bold mt-2 text-nowrap fs-1">
                        {{ $totalConversionRate }} %
                    </h1>
                    <p class="text-nowrap" style="font-size: 14px;">Conversão Total</p>
                </div>
                <div style="margin-left: -10px; width: 100%;">
                    <progress min="0" max="100" value="{{ $totalConversionRate }}"></progress>
                </div>

            </div>
        </div>
    </div>

</div>
