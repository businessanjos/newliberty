<div class="col-md-3 col-lg-3 mb-4">
    <div class="card-pipeline custom-card-flowbit-blue card-body ">
        <div wire:loading>
            <div class="d-flex align-items-center justify-content-start mb-2">
                <i class="fa-sharp fa-regular fa-comment d-inline-flex justify-content-center align-items-center 
                mobile-hidden text-primary rounded" style="width:20px; height:20px;"></i>
                <i class="fa-sharp fa-regular fa-comment d-inline-flex justify-content-center align-items-center 
                fa-xl  desktop-hidden text-primary rounded" style="width:20px; height:20px;"></i>
                <p class="ml-2 mb-0">Leads em follow-up</p>
            </div>
            <div>
                <h1 class="fw-bold mt-2">Carregando
                    <span class="col-12" wire:loading>
                    <x-loading.spinner wire:loading.class='rotate-show' />
                </span>
                </h1>
                <p class="text-nowrap"> <br></p>
            </div>
        </div>

        <div wire:loading.remove>
            <div class="d-flex align-items-center justify-content-start mb-2">
                <i class="fa-sharp fa-regular fa-comment d-inline-flex justify-content-center align-items-center 
                mobile-hidden text-primary rounded" style="width:20px; height:20px;"></i>
                <i class="fa-sharp fa-regular fa-comment d-inline-flex justify-content-center align-items-center 
                fa-xl  desktop-hidden text-primary rounded" style="width:20px; height:20px;"></i>
                <p class="ml-2 mb-0">Leads em follow-up</p>
            </div>
            <div>
                <h1 class="fw-bold mt-2">{{ $totalFollowUp }}</h1>
                <p class="text-nowrap"> {{ $rateTotalLeads }} (%) do total de leads</p>
            </div>
        </div>
    </div>
</div>
