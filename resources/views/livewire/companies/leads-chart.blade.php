<div
    class="p-3 rounded"
    wire:ignore
    x-data="{
        initChart() {
            const canvas = document.getElementById('leadsChart');
            if (!canvas) return;

            const existingChart = Chart.getChart(canvas);
            if (existingChart) existingChart.destroy();

            const isDark = document.documentElement.getAttribute('data-theme') === 'dark';

            const textColor = isDark ? '#ebebeb' : '#000000';
            const gridColor = isDark ? 'rgba(255, 255, 255, 0.1)' : 'rgba(0, 0, 0, 0.1)';

            const data = @js($chartData);
            if (!data || !data.labels) return;

            new Chart(canvas, {
                type: 'bar',
                data: {
                    labels: data.labels,
                    datasets: data.datasets
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        x: {
                            stacked: true,
                            grid: { display: false },
                            ticks: { color: textColor }
                        },
                        y: {
                            stacked: true,
                            beginAtZero: true,
                            grid: { color: gridColor },
                            ticks: { color: textColor }
                        }
                    },
                    plugins: {
                        legend: {
                            position: 'top',
                            labels: {
                                color: textColor,
                                usePointStyle: true,
                                pointStyle: 'circle', // Garante o formato de bolinha
                                padding: 20
                            }
                        },
                        tooltip: {
                            // Opcional: melhora a visualização ao passar o mouse
                            mode: 'index',
                            intersect: false
                        }
                    }
                }
            });
        }
    }"
    x-init="initChart()"
>
    <div class="d-flex justify-content-between text-white mb-3">
        <h4>Leads Novos por Dia</h>
        <div class="text-right">
            <h3 class="mb-0">{{ $chartData['totalGeral'] }}</h3>
            <small class="text-muted">Total 14 dias</small>
        </div>
    </div>

    <div style="height: 300px; width: 100%;">
        <canvas id="leadsChart"></canvas>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</div>
