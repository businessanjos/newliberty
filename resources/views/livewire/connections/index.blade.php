<div class="row">
    <div class="col-xl-3 col-lg-6 mb-4">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="text-muted text-uppercase font-weight-bold" style="font-size: 0.8rem;">Total de
                            Conexões</h5>
                        <span class="h2 font-weight-bolder mb-0">{{ $total }}</span>
                    </div>
                    <div class="col-auto">
                        <i class="fa-solid fa-link fa-2x text-info"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-lg-6 mb-4">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="text-muted text-uppercase font-weight-bold" style="font-size: 0.8rem;">Conexões
                            Ativas</h5>
                        <span
                            class="h2 font-weight-bolder mb-0 text-success">{{ $total  }}</span>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-check-circle fa-2x text-success"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-lg-6 mb-4">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="text-muted text-uppercase font-weight-bold" style="font-size: 0.8rem;">WhatsApp</h5>
                        <span class="h2 font-weight-bolder mb-0">{{ $total  }}</span>
                    </div>
                    <div class="col-auto">
                        <i class="fa-brands fa-whatsapp fa-2x "></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-lg-6  mb-4">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="text-muted text-uppercase font-weight-bold" style="font-size: 0.8rem;">Outros Canais
                        </h5>
                        <span class="h2 font-weight-bolder mb-0">{{ 0 }}</span>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-globe fa-2x text-info"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
