<div class="col-md-12 col-lg-12 mb-2">
    <div class="card card-pipeline">
        <div class="card-body " style="padding: 0px 3% 0px 3% !important;">
            <div wire:loading>
                <div class="row align-items-baseline justify-content-between">
                    <h4 class="col-10">Tempo até Agendamento </h4>
                    <div class="p-0 col-2">
                        <svg xmlns="http://www.w3.org/2000/svg" height="30" width="30" viewBox="0 0 512 512">
                            <!--!Font Awesome Free 6.7.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.-->
                            <path fill="#B197FC"
                                d="M222.7 32.1c5 16.9-4.6 34.8-21.5 39.8C121.8 95.6 64 169.1 64 256c0 106 86 192 192 192s192-86 192-192c0-86.9-57.8-160.4-137.1-184.1c-16.9-5-26.6-22.9-21.5-39.8s22.9-26.6 39.8-21.5C434.9 42.1 512 140 512 256c0 141.4-114.6 256-256 256S0 397.4 0 256C0 140 77.1 42.1 182.9 10.6c16.9-5 34.8 4.6 39.8 21.5z" />
                        </svg>
                    </div>
                </div>
                <h2 class="fw-bold mt-2">
                    Carregando
                </h2>
                {{-- <p class="text-nowrap" style="font-size: 14px;">Tempo médio</p> --}}
            </div>

            <div wire:loading.remove>
                <div class="d-flex flex-row align-items-center justify-content-between">
                    <div class="d-flex flex-row align-items-center">
                        <i class="fa-sharp fa-regular fa-clock d-inline-flex justify-content-center align-items-center
                        mobile-hidden text-white rounded" style="width:20px; height:20px;"></i>
                        <i class="fa-sharp fa-regular fa-clock d-inline-flex justify-content-center align-items-center
                        fa-xl desktop-hidden text-white rounded" style="width:20px; height:20px;"></i>
                        <h5 class="ml-2 mb-0">
                            Tempo até Agendamento
                        </h5>

                    </div>
                    <div>
                        <h4 class="fw-bold mt-2 text-nowrap">
                            {{ isset($avgGeral) ? $avgGeral : 'Sem informação' }}
                        </h4>
                        {{-- <p class="text-nowrap" style="font-size: 14px;">Meta < 5 min</p> --}}
                    </div>
                </div>
                    {{-- <p class="text-nowrap" style="font-size: 14px;">Tempo médio</p> --}}
                </div>
            </div>
        </div>
    </div>
</div>
