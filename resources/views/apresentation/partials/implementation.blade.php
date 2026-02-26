@php
    $cronograma = [
        [
            'sigla' => 'S1',
            'titulo' => 'Semana 1 - Descoberta e Configuração Inicial',
            'desc' => 'Reunião para entender seu negócio, processos e objetivos. Criamos o primeiro prompt personalizado da IA.',
            'tags' => ['Análise do negócio', 'Criação do prompt base', 'Configuração inicial'],
            'destaque' => false
        ],
        [
            'sigla' => 'S2',
            'titulo' => 'Semana 2 - Testes e Primeira Iteração',
            'desc' => 'Você testa o sistema com casos reais. Coletamos feedback e ajustamos o prompt para melhor performance.',
            'tags' => ['Testes com casos reais', 'Coleta de feedback', 'Ajustes no prompt'],
            'destaque' => false
        ],
        [
            'sigla' => 'S3',
            'titulo' => 'Semana 3 - Refinamento e Automações',
            'desc' => 'Refinamos o prompt com base nos resultados. Configuramos automações específicas para seu processo.',
            'tags' => ['Otimização do prompt', 'Automações personalizadas', 'Integração de processos'],
            'destaque' => false
        ],
        [
            'sigla' => 'S4',
            'titulo' => 'Semana 4 - Go Live e Acompanhamento',
            'desc' => 'Sistema em produção completa. Iniciamos o acompanhamento contínuo com atualizações regulares do prompt.',
            'tags' => ['Produção completa', 'Treinamento da equipe', 'Suporte dedicado'],
            'destaque' => false
        ],
        [
            'sigla' => '✨',
            'titulo' => 'Evolução Contínua',
            'desc' => 'Continuamos atualizando e aprimorando o prompt conforme seu negócio evolui e novos casos de uso surgem.',
            'tags' => ['Atualizações mensais', 'Melhorias contínuas', 'Suporte prioritário'],
            'destaque' => true
        ]
    ];
@endphp

<section class="py-5">
    <div class="container py-lg-5">

        <div class="text-center mb-5">
            <div class="d-inline-flex align-items-center gap-2 px-4 py-2 rounded-pill mb-4"
                 style="background-color: rgba(211, 178, 110, 0.1);">
                <i class="bi bi-calendar-event color-ryko"></i>
                <span class="fw-bold color-ryko">Cronograma de Implementação</span>
            </div>
            <h2 class="display-6 fw-bold">Como Implementamos a Liberty</h2>
            <p class="text-muted mx-auto lead mt-0" style="max-width: 750px;">
                Um processo estruturado e personalizado para garantir que a IA seja configurada perfeitamente para o seu negócio.
            </p>
        </div>

        <div class="mx-auto" style="max-width: 900px;">
            <div class="d-flex flex-column gap-4">
                @foreach($cronograma as $passo)
                    <div class="card border-2 shadow-sm rounded-4 overflow-hidden {{ $passo['destaque'] ? 'border-primary border-opacity-50' : 'border-primary border-opacity-10' }}"
                         style="{{ $passo['destaque'] ? 'background: linear-gradient(to right, rgba(13, 110, 253, 0.05), rgba(102, 16, 242, 0.05));' : 'background: rgba(255, 255, 255, 0.8);' }} backdrop-filter: blur(8px);">
                        <div class="card-body p-4">
                            <div class="d-flex flex-column flex-md-row gap-4 align-items-start align-items-md-center">

                                <div class="flex-shrink-0">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center border-2 border-primary border-opacity-25"
                                         style="width: 64px; height: 64px; background-color: rgba(211, 178, 110, 0.1);">
                                        <span class="fs-4 fw-bold color-ryko">{{ $passo['sigla'] }}</span>
                                    </div>
                                </div>

                                <div class="flex-grow-1">
                                    <h1 class="fw-bold mb-2">{{ $passo['titulo'] }}</h1>
                                    <p class="text-muted mb-3">{{ $passo['desc'] }}</p>

                                    <div class="d-flex flex-wrap gap-2">
                                        @foreach($passo['tags'] as $tag)
                                            <span class="badge rounded-pill bg-opacity-10 border py-2 px-3 fw-medium color-ryko" style="font-size: 0.75rem;">
                                                <i class="bi bi-check2-circle me-1"></i>
                                                {{ $tag }}
                                            </span>
                                        @endforeach
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="mt-5 text-center">
            <div class="d-inline-block p-4 rounded-4 border-2 border-primary border-opacity-25 shadow-sm text-start"
                 style="max-width: 800px; background: rgba(211, 178, 110, 0.1);">
                <div class="d-flex gap-3">
                    <i class="bi bi-robot text-primary fs-3"></i>
                    <div>
                        <h2 class="fw-bold mb-2">O Diferencial Liberty</h2>
                        <p class="text-muted mb-0">
                            Nós <strong>criamos e mantemos o prompt personalizado</strong> da sua IA. Você não precisa se preocupar com a configuração técnica - apenas nos dá feedback e nós ajustamos tudo. É como ter uma equipe de IA dedicada ao seu negócio.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
