<div class="col-md-12 col-lg-12 col-sm-12 mb-2">
    <div class="card card-pipeline" >
        <div class="card-body" style="padding: 0px 3% 0px 3% !important;" id='card-custom-kanban-sale-media'>
            <div wire:loading>
                <div class="d-flex align-items-center justify-content-start mb-2">
                    <i class="fa-sharp fa-solid fa-record-vinyl d-inline-flex justify-content-center align-items-center
                    mobile-hidden color-ryko rounded" style="width:20px; height:20px;"></i>
                    <i class="fa-sharp fa-solid fa-record-vinyl d-inline-flex justify-content-center align-items-center
                    fa-xl ms-2 desktop-hidden color-ryko rounded" style="width:20px; height:20px;"></i>
                    <h4 class="ml-2 mb-0">Ciclo total de vendas</h4>

                </div>
                <div>
                    <h2 class="fw-bold mt-2 text-nowrap">
                        Carregando...
                    </h2>
                    {{-- <p class="text-nowrap" style="font-size: 14px;">Meta < 5 min</p> --}}
                </div>
            </div>
            <div wire:loading.remove>
                <div class="d-flex flex-row align-items-center justify-content-between">
                    <div class="d-flex flex-row align-items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-zap h-4 w-4 text-primary color-ryko" data-lov-id="src/components/DashboardOverview.tsx:388:20" data-lov-name="Zap" data-component-path="src/components/DashboardOverview.tsx" data-component-line="388" data-component-file="DashboardOverview.tsx" data-component-name="Zap" data-component-content="%7B%22className%22%3A%22h-4%20w-4%20text-primary%22%7D"><path d="M4 14a1 1 0 0 1-.78-1.63l9.9-10.2a.5.5 0 0 1 .86.46l-1.92 6.02A1 1 0 0 0 13 10h7a1 1 0 0 1 .78 1.63l-9.9 10.2a.5.5 0 0 1-.86-.46l1.92-6.02A1 1 0 0 0 11 14z"></path></svg>
                        <h5 class="m-0 ml-2">
                            Ciclo total de vendas
                        </h5>
                    </div>

                    <div>
                        <h4 class="fw-bold mt-2 text-nowrap">
                            {{ $average }}
                        </h4>
                        {{-- <p class="text-nowrap" style="font-size: 14px;">Meta < 5 min</p> --}}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
