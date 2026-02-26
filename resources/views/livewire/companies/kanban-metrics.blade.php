<div class="col-md-12 col-lg-12 col-sm-12 mb-2">
    @if(!empty($averages))
        <div class="row p-0">
            @foreach ($averages as $data)
                <div class="col-md-12 col-lg-12 mb-2" wire:key="avg-{{ $loop->index }}">
                    <div class="card card-pipeline">
                        <div class="card-body" style="padding: 0px 3% 0px 3% !important;">

                            {{-- Estado de Carregamento --}}
                            <div wire:loading>
                                <div class="row align-items-baseline justify-content-between">
                                    <h4 class="col-10">{{ $data['from'] }} → {{ $data['to'] }}</h4>
                                    <div class="p-0 col-2">
                                        <x-loading.spinner size="30" />
                                    </div>
                                </div>
                                <h2 class="fw-bold mt-2">Carregando</h2>
                            </div>

                            {{-- Conteúdo Renderizado --}}
                            <div wire:loading.remove>
                                <div class="d-flex flex-row align-items-center justify-content-between">
                                    <div class="d-flex flex-row align-items-center">
                                        {{-- Ícone de Relógio/Tempo --}}
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-clock h-4 w-4 text-muted-foreground">
                                            <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
                                        </svg>
                                        <h5 class="ml-2 mb-0">
                                            {{ $data['from'] }} → {{ $data['to'] }}
                                        </h5>
                                    </div>
                                    <div>
                                        <h4 class="fw-bold mt-2 text-nowrap">
                                            {{ $data['media'] }}
                                        </h4>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
