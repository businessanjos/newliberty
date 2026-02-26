@php
    $problemas = [
        [
            'titulo' => 'Leads Perdidos',
            'descricao' => 'Perda de oportunidades por falta de follow-up e acompanhamento estruturado dos contatos.',
            'icone' => 'bi-exclamation-circle',
            'solucao' => 'Follow Journey automático, distribuição inteligente e timeline completa.'
        ],
        [
            'titulo' => 'Conversas Espalhadas',
            'descricao' => 'Múltiplos canais de atendimento sem integração, dificultando o acompanhamento de conversas.',
            'icone' => 'bi-chat-dots',
            'solucao' => 'Chat multicanal centralizado com WhatsApp integrado e IA de conversação.'
        ],
        [
            'titulo' => 'Falta de Visibilidade',
            'descricao' => 'Impossibilidade de medir resultados e acompanhar métricas de performance em tempo real.',
            'icone' => 'bi-graph-down-arrow',
            'solucao' => 'Dashboard com análise SPIN, rankings e métricas completas em tempo real.'
        ],
        [
            'titulo' => 'Equipe Desmotivada',
            'descricao' => 'Baixo engajamento da equipe por falta de metas claras e reconhecimento de resultados.',
            'icone' => 'bi-person-dash',
            'solucao' => 'Sistema de gamificação com rankings, metas individuais e pontuação.'
        ],
        [
            'titulo' => 'Processos Manuais',
            'descricao' => 'Tempo perdido com tarefas repetitivas que poderiam ser automatizadas.',
            'icone' => 'bi-gear-wide-connected',
            'solucao' => 'Automações inteligentes, IA assistente e distribuição automática de leads.'
        ],
        [
            'titulo' => 'Dados Desorganizados',
            'descricao' => 'Informações importantes espalhadas em planilhas e ferramentas diferentes.',
            'icone' => 'bi-files',
            'solucao' => 'Base única com etiquetas, kanban visual e integrações com principais CRMs.'
        ],
        [
            'titulo' => 'Tempo de Resposta Lento',
            'descricao' => 'Demora para responder clientes resulta em perda de oportunidades e insatisfação.',
            'icone' => 'bi-clock-history',
            'solucao' => 'IA de conversação, respostas rápidas e notificações em tempo real.'
        ],
        [
            'titulo' => 'Processos Não Realizados',
            'descricao' => 'Tarefas importantes esquecidas ou não executadas por falta de acompanhamento.',
            'icone' => 'bi-calendar-x',
            'solucao' => 'Agenda integrada, lembretes automáticos e timeline de atividades.'
        ],
        [
            'titulo' => 'Gestão Complexa',
            'descricao' => 'Dificuldade em gerenciar equipe, vendas e clientes de forma integrada e simples.',
            'icone' => 'bi-puzzle',
            'solucao' => 'Plataforma tudo-em-um com interface intuitiva e assistente IA.'
        ],
    ];
@endphp

<section class="py-5">
    <div class="container" style="max-width: 100% !important;">
        <div class="text-center mb-5">
            <div class="d-inline-flex align-items-center gap-2 px-4 py-2 rounded-pill mb-3"
                 style="background-color: rgba(220, 53, 69, 0.1); color: #dc3545;">
                <i class="bi bi-exclamation-circle"></i>
                <span class="small fw-medium">Problemas Comuns</span>
            </div>
            <h2 class="fw-bold h1" style="font-size: 2.25rem">Problemas que Resolvemos</h2>
            <p class="text-muted mx-auto lead mt-0" style="max-width: 700px;">
                A Liberty foi criada para eliminar os principais desafios que empresas enfrentam na gestão de vendas e relacionamento com clientes.
            </p>
        </div>

        <div class="row g-4">
            @foreach($problemas as $item)
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card h-100 border-2 shadow-sm border-light-subtle transition-hover">
                        <div class="card-body p-4">
                            <div class="p-3 rounded-3 mb-4 d-inline-block" style="background-color: rgba(220, 53, 69, 0.1);">
                                <i class="bi {{ $item['icone'] }} text-danger fs-4"></i>
                            </div>
                            <h3 class="card-title fw-bold mb-3">{{ $item['titulo'] }}</h3>
                            <p class="card-text text-muted mb-4">
                                {{ $item['descricao'] }}
                            </p>
                            <div class="d-flex align-items-start gap-2 border-top pt-3">
                                <i class="bi bi-lightning-charge-fill color-ryko mt-1"></i>
                                <span>
                                    <strong class="border-bottom border-primary">Solução:</strong> {{ $item['solucao'] }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<style>
    .transition-hover {
        transition: all 0.3s ease;
    }
    .transition-hover:hover {
        border-color: rgba(220, 53, 69, 0.4) !important;
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
    }
</style>
