<div class="col-12">
    <div wire:loading>
        <div class="table-responsive">
            <table class="table table-striped table-bordered align-middle">
                <thead>
                    <tr>
                        <th>Mensagem enviada</th>
                        <th>Enviados</th>
                        <th>Respondidos</th>
                        <th>Taxa Resposta (%)</th>
                    </tr>
                </thead>
                <tbody>
                    <span class="col-12" wire:loading>
                        <x-loading.spinner wire:loading.class='rotate-show' />
                    </span>
                    Carregando...
                </tbody>
            </table>
        </div>
    </div>

     <div wire:loading.remove>
        <div class="table-responsive">
            <table class="table table-striped table-bordered align-middle">
                <thead>
                    <tr>
                        <th>Mensagem enviada</th>
                        <th>Enviados</th>
                        <th>Respondidos</th>
                        <th>Taxa Resposta (%)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($results ?? [] as $item)
                    <tr>
                        <td>
                            <button 
                                class="btn p-0 text-start border-0 bg-transparent" 
                                wire:click="$set('mensagemSelecionada', {{ json_encode($item->mensagem_enviada) }})"
                                style="word-break: break-word; white-space: normal; cursor: pointer;">
                                {{ Str::limit(!empty($item->mensagem_enviada) ? $item->mensagem_enviada : 'Midia', 25) }}
                            </button>
                        </td>
                        <td>{{ $item->enviados }}</td>
                        <td>{{ $item->respondidos }}</td>
                        <td 
                            @class([
                                'fw-bold',
                                'text-success' => $item->taxa_resposta > 30,
                                'text-warning' => $item->taxa_resposta >= 20 && $item->taxa_resposta <= 30,
                                'text-danger' => $item->taxa_resposta < 20,
                            ])
                            >
                            {{ number_format($item->taxa_resposta, 2, ',', '.') }}%
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted">Nenhum registro encontrado.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Livewire -->
    @if($mensagemSelecionada)
    <div class="modal fade show d-block" style="background-color: rgba(0,0,0,0.5)" wire:click="$set('mensagemSelecionada', null)">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content" wire:click.stop>
                <div class="modal-header">
                    <h5 class="modal-title">Mensagem Completa</h5>
                    <button type="button" class="btn-close" wire:click="$set('mensagemSelecionada', null)"></button>
                </div>
                <div class="modal-body">
                    <div style="white-space: pre-wrap; word-break: break-word;">
                        @php
                            // Verifica se é uma URL de forma mais robusta
                            $isUrl = !empty($mensagemSelecionada) && 
                                    (str_starts_with($mensagemSelecionada, 'http://') || 
                                     str_starts_with($mensagemSelecionada, 'https://') ||
                                     str_starts_with($mensagemSelecionada, 'www.'));
                        @endphp
                        
                        @if($isUrl)
                            @php
                                // Garante que URLs com "www." tenham http://
                                $url = $mensagemSelecionada;
                                if (str_starts_with($url, 'www.')) {
                                    $url = 'https://' . $url;
                                }
                            @endphp
                            <a href="{{ $url }}" target="_blank" rel="noopener noreferrer" class="text-break">
                                {{ $mensagemSelecionada }}
                            </a>
                        @else
                            {{ $mensagemSelecionada ?: 'Midia' }}
                        @endif
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" wire:click="$set('mensagemSelecionada', null)">Fechar</button>
                </div>
            </div>
        </div>
    </div>
    @endif

    <div class="card-footer py-4">
        <nav class="d-flex justify-content-end" aria-label="...">
            {{ $results->links(data:['scrollTo' => false]) }}
        </nav>
    </div>
</div>