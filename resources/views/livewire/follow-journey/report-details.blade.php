<div class="modal fade" id="reportModal{{ $journeyId }}" tabindex="-1" aria-hidden="true" wire:ignore.self>
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Relatório — {{ $journey->title }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <div>
                            <p>Funil:</p>
                            <canvas id="funnelChart{{ $journeyId }}">
                            </canvas>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <h6>Resumo da Jornada</h6>
                        <ul class="list-unstyled">
                            <li><strong>Entraram:</strong> {{ $funnelData['entered'] }}</li>
                            @foreach ($funnelData as $key => $value)
                                @if (Str::startsWith($key, 'step'))
                                    <li>Avançaram ({{ str_replace('_', ' ', Str::title($key)) }}): {{ $value }}</li>
                                @endif
                            @endforeach
                            <li><strong>Converteram:</strong> {{ $funnelData['converted'] }}</li>
                            <li><strong>Tempo médio p/ conversão:</strong> {{ $funnelData['avg_time'] ?? 'N/A' }}</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@script
<script>
    const chartData{{ $journeyId }} = @json($chartData);
    
    const ctx = document.getElementById('funnelChart{{ $journeyId }}').getContext('2d');

    new Chart(ctx, {
        type: 'line', 
        data: {
            labels: chartData{{ $journeyId }}.labels,
            datasets: [{
                label: 'Leads',
                data: chartData{{ $journeyId }}.data,
                backgroundColor: 'rgba(54, 162, 235, 0.6)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1
            }]
        },
        options: {
            indexAxis: 'y', 
            scales: {
                x: {
                    beginAtZero: true
                }
            },
            plugins: {
                legend: { display: false },
                tooltip: { enabled: true }
            }
        }
    });

</script>
@endscript