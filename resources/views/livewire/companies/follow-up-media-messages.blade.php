<div class="col-md-6 col-lg-6 mb-4">
    <div class="card shadow-sm h-100">
        <div class="card-body ">
            <div wire:loading>
                <p>Média Mensagem/ Lead <i class="ml-2 fa-sharp fa-regular fa-comment ms-2"></i></p>
                <h2 class="fw-bold mt-2">
                    Carregando
                    <span class="col-12" wire:loading>
                        <x-loading.spinner wire:loading.class='rotate-show' />
                    </span>
                </h2>
                <p>Aguarde</p>
            </div>

            <div wire:loading.remove>
                <p>Média Mensagem/ Lead <i class="fa-sharp fa-regular fa-comment"></i></p>
                <h2 class="fw-bold mt-2">
                    {{ count($validContacts) }}
                </h2>
            </div>

        </div>
    </div>
</div>
