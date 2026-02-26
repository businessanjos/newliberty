@props(['item', 'loop'])
<div class="d-flex flex-row gap-2">
    <div class="d-flex flex-column">
        <div class="d-flex align-items-start justify-content-center">
            <span class="rounded-circle d-inline-flex align-items-center justify-content-center contact-initials"
                  style="width: 40px; height: 40px; font-weight: 600;">
                <i class="bi bi-check-circle text-success"></i>
            </span>
        </div>
        @if (!$loop->last)
            <div class="d-flex justify-content-center" style="min-height: 100%">
                <span class="border-start h-100"></span>
            </div>
        @endif
    </div>
    <div class="w-full d-flex flex-column mb-4">
        <div class="flex-grow-1 d-flex flex-row mb-1">
            <div class="d-flex flex-column">
                <h2 class="m-0 text-nowrap">{{ $item['title'] }}</h2>
                <small class="fw-lighter"><i class="bi bi-clock mr-1"></i>{{ $item['date'] }}</small>
            </div>
        </div>
        <div class="card">
            <div class="card-body p-3">
                @if(!$item['tag_origin'])
                    Novo lead capturado
                @else
                    Tag de matriz de origem: <strong>{{ $item['tag_origin'] }}</strong>
                @endif
            </div>
        </div>
    </div>
</div>
