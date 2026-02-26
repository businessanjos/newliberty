<div class="col-md-12 col-lg-12 mb-4">
    <div class="card shadow-sm h-100">
        <div class="card-body">
            <h1><i class="bi bi-stars fs-3 me-2 "></i> Insights MOSAIC</h1>

            @if ($averageTimeByTag !== null)
                <div class="d-flex justify-content-between align-items-center mb-3 bg-danger-subtle p-3 rounded">
                    <span title="{{ $waitingLeadNamesTooltip }}" data-bs-toggle="tooltip" data-bs-placement="top">
                        <i class="bi bi-clock text-info m-2"></i>
                        {{ $waitingCount }} leads com Score ≥ 90 aguardam há mais de 8h.
                    </span>
                </div>
            @endif

            @if (!empty($averageTimeByTag))
                <div class="d-flex justify-content-between align-items-center mb-3 bg-warning-subtle p-3 rounded">
                    <span>
                        <i class="bi bi-clock text-info m-2"></i>Leads {{ $averageTimeByTag }} estão com menor
                        taxa de
                        resposta esta semana.
                    </span>
                </div>
            @endif

        </div>
    </div>
</div>
