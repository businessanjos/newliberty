<div class="container-fluid mt-4" wire:init="getChartData">

    @if (session()->has('message'))
        <div class="alert alert-success" x-data="{ show: true }" x-init="setTimeout(() => show = false, 3000)" x-show="show">
            {{ session('message') }}
        </div>
    @endif

    <div class="row ">
        <div class="col-md-12">
            <h1 class="page-title fw-semibold fs-18 mb-0">Dashboard Operacional - WhatsApp</h1>
            <p>Métricas de agendamento e eficiência operacional</p>
        </div>
    </div>

    {{-- Abas para o desktop --}}
    <div class="d-flex justify-content-between align-items-center mt-4 mb-4 mobile-hidden">
        <ul class="nav nav-pills nav-fill flex-column flex-md-row" id="mosaicTab" role="tablist">
            <li class="nav-item">
                <button class=" btn nav-link dash active" id="overview-tab" data-bs-toggle="tab"
                    data-bs-target="#overview" type="button" role="tab" aria-controls="overview"
                    aria-selected="true">
                    Pipeline
                </button>
            </li>
            <li class="nav-item">
                <button class="btn nav-link dash" id="details-tab" data-bs-toggle="tab" data-bs-target="#details"
                    type="button" role="tab" aria-controls="details" aria-selected="false">
                    Follow-up
                </button>
            </li>
            <li class="nav-item">
                <button class="btn nav-link dash" id="analytics-tab" data-bs-toggle="tab" data-bs-target="#analytics"
                    type="button" role="tab" aria-controls="analytics" aria-selected="false">
                    MOSAIC
                </button>
            </li>
        </ul>

        <div class="ms-auto" x-data="{ open: false }" @click.away="open = false" style="position: relative;">
            <button @click="open = !open" class="btn bg-transparent" style="border: 1px solid #ced4da">
                <i class="bi bi-funnel"></i>
                <span>Filtros</span>
            </button>

            <div x-show="open" x-transition class="position-absolute shadow filter-dashboard p-3 mt-2 border rounded"
                style="right:0; z-index: 1000; min-width: 300px;">
                <livewire:companies.filter />
            </div>
        </div>
    </div>

    {{-- Abas para o mobile --}}
    <div
        class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mt-4 mb-4 desktop-hidden">
        <ul class="nav nav-pills nav-fill flex-column flex-md-row w-100" id="mosaicTab" role="tablist">
            <li class="nav-item w-100 w-md-auto">
                <button class="btn nav-link dash active w-100" id="overview-tab" data-bs-toggle="tab"
                    data-bs-target="#overview" type="button" role="tab" aria-controls="overview"
                    aria-selected="true">
                    Pipeline
                </button>
            </li>
            <li class="nav-item w-100 w-md-auto">
                <button class="btn nav-link dash w-100" id="details-tab" data-bs-toggle="tab" data-bs-target="#details"
                    type="button" role="tab" aria-controls="details" aria-selected="false">
                    Follow-up
                </button>
            </li>
            <li class="nav-item w-100 w-md-auto">
                <button class="btn nav-link dash w-100" id="analytics-tab" data-bs-toggle="tab"
                    data-bs-target="#analytics" type="button" role="tab" aria-controls="analytics"
                    aria-selected="false">
                    MOSAIC
                </button>
            </li>
        </ul>

        <div class="mt-3 mt-md-0 ms-md-auto w-100 w-md-auto" x-data="{ open: false }" @click.away="open = false"
            style="position: relative;">
            <button @click="open = !open" class="btn bg-transparent w-100 w-md-auto" style="border: 1px solid #ced4da">
                <i class="bi bi-funnel"></i> Filtros
            </button>

            <div x-show="open" x-transition class="position-absolute shadow filter-dashboard p-3 mt-2 border rounded"
                style="right:0; z-index: 1000; min-width: 300px;">
                <livewire:companies.filter />
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap mb-3">
        <div class="d-flex flex-column">
            <h3 class="mb-0">Pipeline de Conversão</h3>
            <span>Análise detalhada do funil de vendas</span>
        </div>
        <div class="d-flex flex-column">
            <span class="mb-0">Total Leads</span>
            <h1 class="mb-0 align-self-end"> {{ $totalLeads ?? 0 }}</h1>
        </div>
    </div>

    <select class="form-select col-md-2 mb-3" aria-label="Selecione Kanban" wire:model.live="kanbanBoardId"
        wire:change="updateKanbanBoard">
        <option value="">Selecione Kanban</option>
        @foreach ($kanbans as $kanban)
            <option value="{{ $kanban->id }}">{{ $kanban->name }}</option>
        @endforeach
    </select>

    <div class="tab-content" id="mosaicTabContent">
        <div class="tab-pane fade show active" id="overview" role="tabpanel" aria-labelledby="overview-tab">
            @if (empty($kanbanColumns) || $kanbanColumns->isEmpty())
                <div class="parent">
                    <div class="div1">
                        <livewire:companies.conversation-pipeline-messages lazy />
                    </div>
                    <div class="div2">
                        <livewire:companies.conversation-pipeline lazy />

                    </div>
                    <div class="div3">
                        <livewire:companies.conversation-pipeline-scheduling lazy />

                    </div>
                    <div class="div4">
                        <livewire:companies.conversation-pipeline-confirmation lazy />

                    </div>
                    <div class="div5">
                        <livewire:companies.conversation-pipeline-no-show lazy />

                    </div>
                    <div class="div6">
                        <livewire:companies.conversation-pipeline-consultation lazy />

                    </div>
                    <div class="div7">
                        <livewire:companies.conversation-pipeline-sales lazy />

                    </div>
                </div>

                <div class="flex flex-col lg:flex-row w-full mt-4">
                    <div class="mt-2 flex flex-col items-center w-full card-body" style="margin-top: 0px !important; padding: 1% !important;">
                        <h2 class="mt-2 mb-2">Funil de Vendas</h2>
                        <div class="w-full clip-polygon">
                            <livewire:companies.funnel-conversation-pipeline-messages lazy />
                        </div>
                        <div class="clip-polygon" style="width: 90%;">
                            <livewire:companies.funnel-conversation-pipeline lazy />
                        </div>
                        <div class="clip-polygon" style="width: 80%;">
                            <livewire:companies.funnel-conversation-pipeline-scheduling lazy />
                        </div>
                        <div class="clip-polygon" style="width: 70%;">
                            <livewire:companies.funnel-conversation-pipeline-confirmation lazy />
                        </div>
                        <div class="clip-polygon" style="width: 60%;">
                            <livewire:companies.funnel-conversation-pipeline-no-show lazy />
                        </div>
                        <div class="clip-polygon" style="width: 50%;">
                            <livewire:companies.funnel-conversation-pipeline-consultation lazy />
                        </div>
                        <div class="clip-polygon" style="width: 40%;">
                            <livewire:companies.funnel-conversation-pipeline-sales lazy />
                        </div>
                    </div>
                    <div class="w-full ml-2 mt-2 lg:mt-0">
                        @if (empty($kanbanColumns) || $kanbanColumns->isEmpty())
                            <livewire:companies.lead-to-agendamento lazy />
                        @endif
                        @if (empty($kanbanColumns) || $kanbanColumns->isEmpty())
                            <livewire:companies.agendamento-to-consulta lazy />
                        @endif
                        @if (empty($kanbanColumns) || $kanbanColumns->isEmpty())
                            <livewire:companies.consulta-to-venda lazy />
                        @endif
                        @if (empty($kanbanColumns) || $kanbanColumns->isEmpty())
                            <livewire:companies.cicle-avg lazy />
                        @endif

                        <livewire:companies.average-time lazy />
                    </div>
                </div>
            @endif

            @if ($kanbanColumns && $kanbanColumns->isNotEmpty())
                <div class="parent">

                    @foreach ($kanbanColumns as $index => $column)
                        <div class="div{{ $index + 1 }}">

                            <div class="card card-pipeline ">
                                <div class="card-body">

                                    <div wire:loading wire:target="updateKanbanBoard">
                                        <div class="d-flex align-items-center justify-content-start mb-2">
                                            <i class="fa-sharp fa-regular fa-message d-inline-flex justify-content-center align-items-center
                                            mobile-hidden bg-ryko text-white rounded"
                                                style="width:20px; height:20px;"></i>
                                            <p class="ml-2 mb-0">{{ $column->description }}</p>
                                        </div>

                                        <div>
                                            <h2 class="fw-bold mt-2">
                                                <x-loading.spinner wire:loading.class='rotate-show' />
                                            </h2>
                                            <p class="text-nowrap">Carregando...</p>
                                        </div>
                                    </div>

                                    <div wire:loading.remove wire:target="updateKanbanBoard">

                                        <div class="d-flex align-items-center justify-content-start mb-2">
                                            <i class="fa-sharp fa-regular fa-message d-inline-flex justify-content-center align-items-center
                                            mobile-hidden bg-ryko text-white rounded"
                                                style="width:20px; height:20px;"></i>
                                            <i class="fa-sharp fa-regular fa-message d-inline-flex justify-content-center align-items-center
                                            fa-xl ms-2 desktop-hidden bg-ryko text-white rounded"
                                                style="width:20px; height:20px;"></i>
                                            <p class="ml-2 mb-0">{{ $column->description }}</p>
                                        </div>

                                        <div>
                                            <h1 class="fw-bold mt-2">
                                                {{ $column->kanban_column_contacts_count ?? 0 }}
                                            </h1>
                                            <p class="text-nowrap">
                                                {{ $column->conversion }}% Conversão
                                            </p>
                                        </div>

                                    </div>

                                </div>
                            </div>

                        </div>
                    @endforeach
                </div>

                <div class="flex flex-col lg:flex-row w-full mt-4">
                    <div class="d-flex flex-column w-full card-body" style="padding: 1% !important">
                <h2 class="mt-2 mb-2 text-center">Funil de Vendas</h2>

                @foreach ($kanbanColumns as $index => $column)
                @php
                    $bgColor = '';
                    $pinColor = '#9d7b4f';
                    if ($index === 2) {
                        $bgColor = '#586d6e';
                        $pinColor = '#46595A';
                    } elseif ($index === 3) {
                        $bgColor = '#75898a';
                        $pinColor = '#576B6A';
                    }
                @endphp
                        <div class="flex flex-col items-center">
                            <div class="div{{ $index + 1 }} clip-polygon" style="width: {{ 100 - $index * 10 }}%; heigth: 20%; ">

                                <div class="shadow-sm ">
                                    <div class="card-body bg-ryko"
                                        style="padding: 0px !important; {{ $bgColor ? "background-color: $bgColor !important;" : '' }}">
                                        <div wire:loading>
                                            <div class="d-flex align-items-center justify-content-between mb-2">
                                                <p class="ml-2 mb-0 fw-semibold">Carregando...</p>

                                                <div class="text-end">
                                                    <span class="badge bg-white text-dark px-3 py-1">...</span>
                                                    <p class="text-muted small mb-0">Aguarde</p>
                                                </div>
                                            </div>

                                            <h2 class="fw-bold mt-2">
                                                <x-loading.spinner wire:loading.class='rotate-show' />
                                            </h2>
                                        </div>

                                        <div wire:loading.remove wire:target="updateKanbanBoard">
                                            <div class="d-flex align-items-center justify-content-between mb-2">
                                                <p class="ml-4 mb-0 fw-semibold">{{ $column->description }}</p>

                                                <div class="text-end">
                                                    <span class="text-white px-3 py-1 d-block pt-2 d-flex gap-2">
                                                        <span class="d-flex flex-column gap-0 h-auto border-right pr-2">
                                                            <p class="p-0 m-0">Atual</p>
                                                            <span class="d-flex align-items-center justify-content-center">
                                                                {{ $column->kanban_column_contacts_count ?? 0 }}
                                                            </span>
                                                        </span>
                                                        <span class="d-flex flex-column">
                                                            <span class="d-flex justify-content-center">
                                                                <b>passaram</b>
                                                            </span>
                                                            <span class="d-flex justify-content-center gap-2">
                                                               <span>{{ $column->contact_passed }}</span>
                                                               <span class="badge badge-pill badge-primary" style="background-color: {{ $pinColor }}; color: #fff">{{ $column->conversion }}%</span>
                                                            </span>
                                                        </span>
                                                    </span>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                @endforeach
                    </div>
                    <div class="ml-2 w-full mt-2 mt-md-0">
                        <livewire:companies.average-time lazy />

                        <livewire:companies.kanban-metrics
                            :kanbanBoardId="$kanbanBoardId"
                            :key="'metrics-'.$kanbanBoardId"
                            lazy
                        />
                    </div>
                </div>
            @endif
        <div class="row mt-5 p-0">
            {{-- @if (empty($kanbanColumns) || $kanbanColumns->isEmpty())
                <livewire:companies.cicle-avg lazy />
            @endif

            <livewire:companies.average-time lazy /> --}}

            <livewire:companies.leads-chart lazy>

            <livewire:companies.high-score lazy />

            @if (empty($kanbanColumns) || $kanbanColumns->isEmpty())
                <livewire:companies.average-conversion-rate lazy />
            @endif
            @if (!empty($kanbanColumns) && !$kanbanColumns->isEmpty())
                <livewire:companies.dynamic-average-conversion-rate lazy />
            @endif

        </div>

        <div class="row p-0">
            <livewire:companies.time-saved lazy />
        </div>
    </div>

    <div class="tab-pane fade" id="details" role="tabpanel" aria-labelledby="details-tab">
        <div class="row p-0">
            <livewire:companies.leads-follow-up lazy />

            <livewire:companies.reactivated-leads lazy />

            <livewire:companies.reactivated-time lazy />

            <livewire:companies.scheduled-follow-up lazy />

        </div>

        <div class="row  p-0">
            <livewire:companies.follow-up-sent lazy />

            <livewire:companies.avg-follow-ups-until-response lazy />

            <livewire:companies.contacts-inertia lazy />

        </div>

        <div class="row  p-0">
            <livewire:companies.time-saved-follow-up lazy />
        </div>

        <div class="col-md-12 col-lg-12 mb-2 mt-4">
            <h3>Análise de Eficiência por Período</h3>
        </div>
        <div class="parent">
            <livewire:companies.efficiency-period-morning lazy />

            <livewire:companies.efficiency-period-afternoon lazy />

            <livewire:companies.efficiency-period-night lazy />
        </div>
        <div class="mt-4">
            <div
                class="custom-card-flowbit-blue card shadow-sm inset-0 bg-gradient-to-br from-blue-100 to-transparent dark:from-blue-900 dark:to-transparent left-0">
                <div
                    class="custom-card-flowbit-blue card-body inset-0 bg-gradient-to-br from-blue-100 to-transparent dark:from-blue-900 dark:to-transparent left-0">
                    <h4 class="card-title">📊 Ranking: Follow-ups por Período</h4>
                    <div class="row">
                        <livewire:companies.efficiency-follow-up lazy />
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="tab-pane fade" id="analytics" role="tabpanel" aria-labelledby="analytics-tab">

        <div class="row">
            @forelse ($groupedTags as $type => $tags)
                @php
                    switch ($type) {
                        case 0:
                            $label = 'M - Matriz de Origem';
                            $chartType = 'bar';
                            $color = 'success';
                            break;
                        case 1:
                            $label = 'O - Observação Emocional';
                            $chartType = 'doughnut';
                            $color = 'primary';
                            break;
                        case 2:
                            $label = 'S - Sinais de Ação';
                            $chartType = 'line';
                            $color = 'primary';
                            break;
                        case 3:
                            $label = 'A - Aceleração';
                            $chartType = 'line';
                            $color = 'warning';
                            break;
                        case 4:
                            $label = 'I - Índice de Fit';
                            $chartType = 'bar';
                            $color = 'index-fit';
                            break;
                        case 5:
                            $label = 'C - Classificação Final (score)';
                            $chartType = 'bar';
                            $color = 'danger';
                            break;
                        case 6:
                            $label = 'QP -Qualificação Personalizada';
                            $chartType = 'bar';
                            break;
                    }
                @endphp

                <div class="col-md-6 {{ $type == 6 ? 'col-lg-12' : 'col-lg-4' }}  mb-4">
                    <div class="card shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <span class="rounded-circle bg-{{ $color }}"
                                    style="width: 10px; height: 10px; margin-right: 5px"></span>
                                <strong style="font-size: 20px;" class="ml-1 ms-1">{{ $label }}</strong>
                            </div>

                            <div class="doughnut-wrapper">
                                <canvas id="chart-{{ $type }}" wire:key="chart-{{ $type }}"
                                    style="max-height: 220px; justify-content: center; align-items: center; margin-top: 20px"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

            @empty
                <p class="text-center">Nenhuma etiqueta encontrada.</p>
            @endforelse

            <livewire:companies.insights lazy />

        </div>
        <div class="row">
            <div class="col-md-12 col-lg-12 mb-4">
                <div class="parent">
                    <livewire:companies.cicle-avg-partial lazy />

                    <livewire:companies.high-month-conversion lazy />

                    <livewire:companies.waiting-a-day lazy />

                </div>
            </div>
        </div>
    </div>
</div>
</div>

@script
    <script>
        $(document).on('shown.bs.tab', '#analytics-tab', function() {
            Object.values(charts).forEach(chart => {
                if (chart) {
                    chart.resize();
                }
            });
        });

        let charts = {};

        function renderCharts(chartData) {
            Object.entries(chartData).forEach(([type, data]) => {

                const canvasId = `chart-${type}`;
                const ctx = document.getElementById(canvasId);
                if (!ctx) return;

                // Destrói gráfico anterior se já existir
                if (charts[type]) {
                    charts[type].destroy();
                }

                let chartType = 'bar';
                if (type == 1) chartType = 'doughnut';
                if (type == 2) chartType = 'line';

                // Configuração padrão
                const options = {
                    responsive: true,
                    plugins: {
                        legend: {
                            display: false,
                        },
                        tooltip: {
                            bodyFont: {
                                size: 10
                            }
                        }
                    },
                };

                // Detecta se tem múltiplos datasets (formato novo)
                const hasMultipleDatasets = data.datasets && data.datasets.length > 1;

                if (hasMultipleDatasets) {
                    // Configuração para múltiplos datasets e eixo Y duplo
                    options.scales = {

                        x: {
                            ticks: {
                                font: {
                                    size: 10
                                },
                            },
                        },
                    };
                } else {
                    // Configuração para gráfico simples
                    if (chartType === 'line' || chartType === 'bar') {
                        options.scales = {
                            x: {
                                ticks: {
                                    font: {
                                        size: 10
                                    }
                                }
                            },
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    font: {
                                        size: 10
                                    }
                                }
                            }
                        };
                    }
                }

                if (chartType === 'doughnut') {
                    options.cutout = '50%';
                    options.aspectRatio = 1.2;
                    options.maintainAspectRatio = true;
                    options.plugins.legend.display = false;
                }

                // Mapeamento de cores por label (para type == 5) Score
                const labelColors = {
                    "SCORE-ALTO": "#00c77f",
                    "SCORE-MÉDIO": "#ffe100ff",
                    "SCORE-BAIXO": "#f59e2e",
                };

                // Monta o gráfico
                charts[type] = new Chart(ctx, {
                    type: chartType,
                    data: hasMultipleDatasets ? data : {
                        labels: data.labels,
                        datasets: [{
                            label: chartType !== 'doughnut' ? 'Leads' : '',
                            data: data.data,
                            backgroundColor: type == 5 ?
                                data.labels.map(lbl => labelColors[lbl] || "#999") :
                                data.colors,
                            borderColor: '#333',
                            borderWidth: 1,
                            tension: 0.4,
                        }]
                    },
                    options: options,
                });
            });
        }

        document.addEventListener("DOMContentLoaded", function() {
            const chartData = @json($chartData);
            renderCharts(chartData);

        });

        Livewire.on('updateChart', function(chartData) {
            renderCharts(chartData[0]);
        });

        $(document).on('click', '#analytics-tab', function(e) {
            $('.filter').addClass('d-none');
        });

        $(document).on('click', '#overview-tab', function(e) {
            $('.filter').removeClass('d-none');
        });

        $(document).on('click', '#details-tab', function(e) {
            $('.filter').removeClass('d-none');
        });
    </script>
@endscript
