<div class="card-pipeline custom-card-flowbit-blue card-body inset-0 bg-gradient-to-br from-blue-100 to-transparent dark:from-blue-900 dark:to-transparent left-0">

    <div wire:loading>
        <p>Tarde (12h-18h) <i class="ml-2 fa-sharp fa-regular fa-comment ms-2"></i></p>
        <h2 class="fw-bold mt-2">
            Carregando
            <span class="col-12" wire:loading>
                <x-loading.spinner wire:loading.class='rotate-show' />
            </span>
        </h2>
        <p>Aguarde</p>
    </div>

    <div wire:loading.remove>
        <div class="row align-items-baseline justify-content-between">
            <p class="col-10">Tarde (12h-18h)</p>
            <div class="p-0 col-2">
                <i class="fa-sharp fa-regular fa-clock ms-2 mobile-hidden"></i>
                <i class="fa-sharp fa-regular fa-clock fa-xl ms-2 desktop-hidden"></i>
            </div>
        </div>
        <h2 class="fw-bold mt-2">
            {{ number_format($conversionRate, 0, ',', '.') . ' %' ?? $conversionRate }}
        </h2>
        <div style="width: 100%;">
            <progress min="0" max="100" value="{{ $conversionRate }}"></progress>
        </div>
        <p class="text-nowrap">Taxa de resposta</p>
    </div>

</div>
