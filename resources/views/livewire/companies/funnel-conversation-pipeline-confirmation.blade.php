<div class="shadow-sm">
    <div class="card-body" style="background-color: #75898a; padding: 0px !important">
        <div wire:loading>
            <div class="d-flex align-items-center justify-content-between mb-2">
                <p class="ml-2 mb-0 fw-semibold">Carregando...</p>

                <div class="text-end">
                    <span class="badge bg-white text-dark px-3 py-1">...</span>
                    <p class="text-muted small mb-0">Aguarde</p>
                </div>
            </div>

            <h2 class="fw-bold mt-2">
                <x-loading.spinner wire:loading.class='rotate-show' />
            </h2>
        </div>

        <div wire:loading.remove>
            <div class="d-flex align-items-center justify-content-between mb-2">
                <p class="ml-4 mb-0 mt-2 fw-semibold">Confirmações</p>

                <div class="text-end">
                    <span class="text-white px-3 py-1 d-block pt-2 d-flex gap-2">
                        <span class="d-flex flex-column gap-0 h-auto border-right pr-2">
                            <p class="p-0 m-0">Atual</p>
                            <span class="d-flex align-items-center justify-content-center">
                                {{ $totalConversion }}
                            </span>
                        </span>
                        <span class="d-flex flex-column">
                            <span class="d-flex justify-content-center">
                                <b>passaram</b>
                            </span>
                            <span class="d-flex justify-content-center gap-2">
                            <span>
                                {{ $contacts_passed }}
                            </span>
                            <span class="badge badge-pill badge-primary" style="background-color: #576B6A; color: #fff">
                                {{ $totalConversionRate }}%
                            </span>
                            </span>
                        </span>
                    </span>

                </div>
            </div>
        </div>

    </div>
</div>
