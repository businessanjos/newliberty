@php
    $planos = [
        [
            'nome' => 'Liberty Basic - Mensal',
            'preco' => '997',
            'parcela_mensal' => null,
            'leads' => '200',
            'popular' => false,
            'recursos' => [
                "WhatsApp Web (não oficial)",
                "Dashboard da operação",
                "Prompt pronto da IA",
                "Follow Journey",
                "Etiquetagem automática MOSAIC",
                "Qualificação e score dos leads",
                "Distribuição automática de leads",
                "Gestão automática de kanban",
                "Agenda e agendamentos automáticos",
                "Monitoramento para gestão",
                "Mensagens rápidas para agilizar atendimento",
                "Até 4 atendentes conectados",
                "Suporte básico",
                "Integração com Clínica Ryka",
                "Até 500 novos leads por mês"
            ]
        ],
        [
            'nome' => 'Liberty Basic - Anual',
            'preco' => '9900',
            'parcela_mensal' => '825',
            'leads' => '500',
            'popular' => false,
            'recursos' => [
                "Tudo do Basic",
                "Disparo de campanhas segmentadas",
                "WhatsApp Web (não oficial)",
                "Prompt pronto da IA",
                "500 leads novos por mês",
                "Suporte básico"
            ]
        ],
        [
            'nome' => 'Liberty Premium - Mensal',
            'preco' => '2.500',
            'parcela_mensal' => null,
            'leads' => '1.000',
            'popular' => true,
            'recursos' => [
                "Tudo do Basic",
                "Disparo de campanhas segmentadas",
                "Chat multicanal",
                "Atualização de prompt inclusa",
                "Conexão com API oficial",
                "1.000 leads novos por mês",
                "Suporte prioritário"
            ]
        ],
        [
            'nome' => 'Liberty Premium - Anual',
            'preco' => '17964',
            'parcela_mensal' => '1497',
            'leads' => '3.000+',
            'popular' => false,
            'recursos' => [
                "Tudo do Basic",
                "Disparo de campanhas segmentadas",
                "Chat multicanal",
                "Atualização de prompt inclusa",
                "Conexão com API oficial",
                "1.000 leads novos por mês",
                "Suporte prioritário"
            ]
        ]
    ];
@endphp

<section class="py-5">
    <div class="container-fluid px-lg-5">
        <div class="text-center mb-5">
            <h1 class="fw-bold">Assinaturas Mensais</h1>
            <p class="text-muted">Escolha o plano ideal para a escala do seu negócio</p>
        </div>

        <div class="row g-3">
            @foreach($planos as $plano)
                <div class="col-12 col-md-6 col-xl-3">
                    <div class="card h-100 border-2 rounded-4 shadow-sm overflow-hidden {{ $plano['popular'] ? 'border-primary' : 'border-white' }}"
                         style="background-clip: padding-box;">

                        @if($plano['popular'])
                            <div class="color-ryko text-white text-center py-1 fw-bold small">MAIS ESCOLHIDO</div>
                        @endif

                        <div class="card-body p-4 d-flex flex-column text-center">
                            <h5 class="fw-bold mb-3">{{ $plano['nome'] }}</h5>

                            <div class="mb-3">
                                <span class="text-muted small">R$</span>
                                <span class="display-6 fw-bold">{{ $plano['preco'] }}</span>
                                <span class="text-muted small">/mês</span>
                            </div>

                            @if($plano['parcela_mensal'])
                                <div class="mb-3">
                                    <span class="text-muted small">Anual ( parcelado em 12x de {{ $plano['parcela_mensal'] }} )</span>
                                </div>
                            @endif

                            <div class="py-2 px-3 rounded-3 mb-4 bg-light border">
                                <span class="fw-bold color-ryko">{{ $plano['leads'] }} leads</span>
                                <small class="text-muted d-block" style="font-size: 0.7rem;">capacidade mensal</small>
                            </div>

                            <ul class="list-unstyled text-start mb-4 flex-grow-1">
                                @foreach($plano['recursos'] as $recurso)
                                    <li class="mb-2 small d-flex align-items-start gap-2">
                                        <i class="bi bi-check2 text-primary fw-bold"></i>
                                        <span>{{ $recurso }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<style>
    .btn-white:hover {
        background: #f8f9fa !important;
        transform: scale(1.02);
        transition: all 0.2s;
    }
    .card { transition: transform 0.2s ease-in-out; }
    .card:hover { transform: translateY(-3px); }
</style>
