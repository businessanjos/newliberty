@php
    $camadas = [
        [
            'titulo' => 'Sensorial',
            'icone' => 'bi-bullseye',
            'faz' => 'Percebe leads, emoções e contexto',
            'impacto' => 'O vendedor sabe quem abordar e como falar',
            'cor_hex' => '#d3b06f',
            'background-color-icon' => 'rgba(211, 178, 110, 0.1)'
        ],
        [
            'titulo' => 'Motora',
            'icone' => 'bi-lightning-charge',
            'faz' => 'Executa tarefas operacionais',
            'impacto' => 'Tudo acontece sozinho no bastidor',
            'cor_hex' => '#506868',
            'background-color-icon' => 'rgba(80, 104, 104, 0.1)'
        ],
        [
            'titulo' => 'Cognitiva',
            'icone' => 'bi-robot',
            'faz' => 'Aprende e antecipa',
            'impacto' => 'O sistema prevê o que vai acontecer',
            'cor_hex' => '#d3b06f',
            'background-color-icon' => 'rgba(211, 178, 110, 0.1)'
        ],
        [
            'titulo' => 'Neural',
            'icone' => 'bi-plugin',
            'faz' => 'Conecta e sincroniza',
            'impacto' => 'Toda a operação trabalha em uníssono',
            'cor_hex' => '#506868',
            'background-color-icon' => 'rgba(80, 104, 104, 0.1)'
        ],
    ];
@endphp

<section class="py-5">
    <div class="container" style="max-width: 100%">
        <div class="text-center mb-5">
            <div class="d-inline-flex align-items-center gap-2 px-4 py-2 rounded-pill mb-3"
                 style="background-color: rgba(211, 178, 110, 0.1);">
                <i class="bi bi-stars color-ryko"></i>
                <span class="fw-medium color-ryko">Visão Conceitual</span>
            </div>
            <h2 class="fw-bold h1" style="font-size: 2.25rem">🔮 Visão Geral do Exoesqueleto</h2>
            <p class="text-muted mx-auto lead mt-0" style="max-width: 750px;">
                A Liberty funciona como um exoesqueleto para sua operação comercial, potencializando cada camada do processo de vendas.
            </p>
        </div>

        <div class="mx-auto">
            <div class="card overflow-hidden border border-primary border-opacity-10">

                <div class="card-body p-4 p-md-5">
                    <div class="d-flex flex-column gap-4">

                        @foreach($camadas as $camada)
                            <div class="row g-3 p-4 rounded-4 border bg-opacity-75 shadow-sm transition-hover-simple align-items-center"
                                 style="backdrop-filter: blur(8px);">

                                <div class="col-12 col-md-4">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="p-2 rounded-3" style="background-color: {{ $camada['background-color-icon'] }}">
                                            <i class="bi {{ $camada['icone'] }} fs-5" style="color: {{ $camada['cor_hex'] }};"></i>
                                        </div>
                                        <div>
                                            <h3 class="h5 fw-bold mb-0">{{ $camada['titulo'] }}</h3>
                                            <small class="text-muted text-uppercase fw-semibold" style="font-size: 0.7rem;">Camada</small>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12 col-md-4 border-start-md px-md-4">
                                    <h4 class="font-size-exoeskeleton-card fw-bold text-muted mb-2">O que faz</h4>
                                    <p class="font-size-exoeskeleton-card mb-0">{{ $camada['faz'] }}</p>
                                </div>

                                <div class="col-12 col-md-4">
                                    <h4 class="font-size-exoeskeleton-card fw-bold text-muted mb-2">Impacto direto</h4>
                                    <p class="font-size-exoeskeleton-card mb-0 fw-medium" style="color: {{ $camada['cor_hex'] }};">
                                        {{ $camada['impacto'] }}
                                    </p>
                                </div>
                            </div>
                        @endforeach

                    </div>

                    <div class="mt-5 p-4 rounded-4 border border-primary border-opacity-25" style="background: linear-gradient(to right, rgba(210, 174, 109, 0.10), rgba(22, 22, 22, 0.1), rgba(210, 174, 109, 0.10));">
                        <div class="d-flex gap-3">
                            <i class="bi bi-stars color-ryko fs-4"></i>
                            <div>
                                <h4 class="h5 fw-bold mb-2 fs-5">O Resultado</h4>
                                <p class="text-muted mb-0">
                                    Cada camada do exoesqueleto Liberty potencializa sua operação: desde a percepção inteligente de leads até a execução automática de processos, criando uma operação comercial sincronizada e altamente eficiente.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .transition-hover-simple {
        transition: transform 0.2s ease, border-color 0.2s ease;
        border-color: rgba(0,0,0,0.05) !important;
    }
    .transition-hover-simple:hover {
        transform: scale(1.01);
        border-color: rgba(211, 178, 110, 0.1) !important;
    }
    @media (min-width: 768px) {
        .border-start-md {
            border-left: 1px solid rgba(0,0,0,0.1) !important;
        }
    }
</style>
