@php
    $integracoes = [
        [
            'titulo' => 'API Oficial',
            'descricao' => 'WhatsApp Business API com recursos avançados e confiabilidade máxima',
            'icone' => 'bi-chat-dots-fill',
            'status' => 'Ativo',
            'badge_class' => 'bg-success-subtle text-success border-success-subtle',
            'icon_bg' => 'linear-gradient(135deg, rgba(25, 135, 84, 0.1), rgba(25, 135, 84, 0.2))',
            'icon_color' => '#198754',
            'opacity' => '1'
        ],
        [
            'titulo' => 'WhatsApp Web',
            'descricao' => 'Conexão rápida via QR Code para começar imediatamente',
            'icone' => 'bi-whatsapp',
            'status' => 'Ativo',
            'badge_class' => 'bg-success-subtle text-success border-success-subtle',
            'icon_bg' => 'linear-gradient(135deg, rgba(25, 135, 84, 0.1), rgba(25, 135, 84, 0.2))',
            'icon_color' => '#198754',
            'opacity' => '1'
        ],
        [
            'titulo' => 'Instagram',
            'descricao' => 'Gerencie suas conversas do Instagram Direct em um só lugar',
            'icone' => 'bi-instagram',
            'status' => 'Em breve',
            'badge_class' => 'bg-warning-subtle text-warning border-warning-subtle',
            'icon_bg' => 'linear-gradient(135deg, rgba(214, 51, 132, 0.1), rgba(111, 66, 193, 0.1))',
            'icon_color' => '#d63384',
            'opacity' => '0.75'
        ],
        [
            'titulo' => 'Sites',
            'descricao' => 'Capture leads direto do seu site com formulários integrados',
            'icone' => 'bi-megaphone',
            'status' => 'Em breve',
            'badge_class' => 'bg-warning-subtle text-warning border-warning-subtle',
            'icon_bg' => 'linear-gradient(135deg, rgba(13, 110, 253, 0.1), rgba(102, 16, 242, 0.1))',
            'icon_color' => '#0d6efd',
            'opacity' => '0.75'
        ],
    ];
@endphp

<section class="py-5">
    <div class="container py-lg-5">

        <div class="text-center mb-5">
            <div class="d-inline-flex align-items-center gap-2 px-4 py-2 rounded-pill mb-4"
                 style="background-color: rgba(211, 178, 110, 0.1); color: #0d6efd;">
                <i class="bi bi-plug-fill color-ryko"></i>
                <span class="small fw-bold text-uppercase tracking-wider color-ryko">Conexões Disponíveis</span>
            </div>
            <h2 class="display-5 fw-bold">Integre Seus Canais</h2>
            <p class="text-muted mx-auto lead mt-0" style="max-width: 750px;">
                Conecte a Liberty aos principais canais de comunicação e comece a gerenciar tudo em um só lugar.
            </p>
        </div>

        <div class="row g-4 justify-content-center">
            @foreach($integracoes as $item)
                <div class="col-12 col-md-6 col-lg-3" style="opacity: {{ $item['opacity'] }};">
                    <div class="card h-100 border-2 shadow-sm transition-hover-card text-center p-4 rounded-4">

                        <div class="mb-3">
                            <span class="badge rounded-pill border py-2 px-3 {{ $item['badge_class'] }}">
                                @if($item['status'] == 'Ativo')
                                    <i class="bi bi-check-circle-fill me-1"></i>
                                @endif
                                {{ $item['status'] }}
                            </span>
                        </div>

                        <div class="rounded-4 mx-auto mb-4 d-flex align-items-center justify-content-center"
                             style="width: 70px; height: 70px; background: {{ $item['icon_bg'] }};">
                            <i class="bi {{ $item['icone'] }} fs-1" style="color: {{ $item['icon_color'] }};"></i>
                        </div>

                        <h3 class="h5 fw-bold mb-2">{{ $item['titulo'] }}</h3>
                        <p class="text-muted mb-0">
                            {{ $item['descricao'] }}
                        </p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<style>
    /* Efeito de Hover igual ao Tailwind */
    .transition-hover-card {
        transition: all 0.3s ease;
        border-color: rgba(0, 0, 0, 0.08) !important;
    }
    .transition-hover-card:hover {
        transform: translateY(-8px);
        border-color: #d3b06f !important;
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.08) !important;
    }

    /* Utilitário de espaçamento de letras */
    .tracking-wider {
        letter-spacing: 0.05em;
    }
</style>
