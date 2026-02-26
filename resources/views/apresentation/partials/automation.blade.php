@php
    $cardsIA = [
        [
            'titulo' => 'Gestão Automática do Kanban',
            'descricao' => 'A IA movimenta leads automaticamente entre as etapas do funil baseado em interações e comportamento.',
            'icone' => 'bi-kanban',
            'beneficios' => [
                'Move leads para etapas corretas automaticamente',
                'Identifica oportunidades prontas para fechamento',
                'Alerta sobre leads estagnados ou esquecidos'
            ]
        ],
        [
            'titulo' => 'Distribuição Inteligente',
            'descricao' => 'Distribui leads para os vendedores mais adequados considerando performance e disponibilidade.',
            'icone' => 'bi-people',
            'beneficios' => [
                'Analisa perfil do lead e do vendedor',
                'Balanceia carga de trabalho da equipe',
                'Redireciona leads inativos automaticamente'
            ]
        ],
        [
            'titulo' => 'Agenda Automatizada',
            'descricao' => 'Gerencia compromissos e sugere os melhores horários para reuniões de fechamento.',
            'icone' => 'bi-calendar3',
            'beneficios' => [
                'Cria follow-ups baseado na jornada',
                'Sugere melhor timing para contato',
                'Envia lembretes automáticos para a equipe'
            ]
        ],
        [
            'titulo' => 'Processos e Follow Journey',
            'descricao' => 'Executa sequências de follow-up automaticamente e registra tudo na timeline.',
            'icone' => 'bi-signpost-split',
            'beneficios' => [
                'Executa sequências automaticamente',
                'Registra todas interações na timeline',
                'Identifica pontos de atenção na jornada'
            ]
        ],
        [
            'titulo' => 'Etiquetagem MOSAIC',
            'descricao' => 'Sistema inteligente que classifica leads automaticamente usando análise de comportamento.',
            'icone' => 'bi-tags',
            'beneficios' => [
                'Aplica etiquetas MOSAIC automaticamente',
                'Cria e aplica etiquetas personalizadas',
                'Organiza contatos por categorias inteligentes'
            ]
        ],
        [
            'titulo' => 'Análise de Conversas',
            'descricao' => 'Analisa conversas em tempo real e extrai insights para qualificação.',
            'icone' => 'bi-chat-heart',
            'beneficios' => [
                'Identifica intenção de compra',
                'Sugere respostas e próximos passos',
                'Detecta sentimento e urgência'
            ]
        ],
        [
            'titulo' => 'Monitoramento para Gestores',
            'descricao' => 'Gestores podem acompanhar conversas da equipe em tempo real e receber análises automáticas de performance.',
            'icone' => 'bi-shield-check',
            'beneficios' => [
                'Visualização de conversas em tempo real',
                'Análise de qualidade de atendimento',
                'Feedback contextualizado e coaching automático'
            ]
        ],
    ];
@endphp

<section class="py-5 px-3">
    <div class="container py-5 border border-primary border-opacity-10" style="max-width: 100%; border-radius: 8px">

        <div class="text-center mb-5">
            <div class="d-inline-flex align-items-center gap-2 px-4 py-2 rounded-pill mb-3"
                 style="background-color: rgba(211, 178, 110, 0.1);">
                <i class="bi bi-robot color-ryko"></i>
                <span class="color-ryko fw-medium">Automação Inteligente</span>
            </div>
            <h2 class="fw-bold h1" style="font-size: 2.25rem">A IA Cuida dos Processos</h2>
            <p class="text-muted mx-auto lead mt-0" style="max-width: 750px;">
                Nossa inteligência artificial não apenas responde perguntas - ela gerencia ativamente seus processos de vendas, liberando sua equipe para focar no que realmente importa.
            </p>
        </div>

        <div class="row g-4 justify-content-center">
            @foreach($cardsIA as $card)
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card h-100"
                         style="backdrop-filter: blur(10px); border-radius: 1.25rem;">
                        <div class="card-body p-4">
                            <div class="p-3 rounded-3 bg-opacity-10 d-inline-block mb-3" style="background-color: rgba(211, 178, 110, 0.1);">
                                <i class="bi {{ $card['icone'] }} color-ryko fs-4"></i>
                            </div>
                            <h2 class="card-title fw-bold">{{ $card['titulo'] }}</h2>
                            <p class="card-text text-muted mb-4">{{ $card['descricao'] }}</p>

                            <ul class="list-unstyled mb-0">
                                @foreach($card['beneficios'] as $beneficio)
                                    <li class="d-flex gap-2 mb-2 text-muted">
                                        <i class="bi bi-check-circle-fill color-ryko mt-1"></i>
                                        <span>{{ $beneficio }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-5 text-center">
            <div class="d-inline-block p-4 rounded-4 border-2 border-primary border-opacity-25 shadow-sm">
                <div class="d-flex align-items-center justify-content-center gap-3 mb-2">
                    <i class="bi bi-stars text-primary fs-4"></i>
                    <span class="fw-bold fs-5">Resultado</span>
                </div>
                <p class="mb-0 text-muted">
                    Sua equipe ganha <strong class="fw-bold">até 60% mais tempo</strong> para focar em vendas, enquanto a IA cuida de toda a operação nos bastidores.
                </p>
            </div>
        </div>
    </div>
</section>

<style>
    .transition-hover {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .transition-hover:hover {
        transform: translateY(-5px);
        box-shadow: 0 1rem 3rem rgba(211, 178, 110, 0.1) !important;
    }
</style>
