                {{-- ÁREA DE CONTEÚDO: LISTA OU TABELA --}}
                <div class="container">

                    {{-- MODO TABELA --}}
                    @if ($viewMode === 'table')
                        <div class="card">
                            <div class="card-body">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Nome da Etiqueta</th>
                                            <th class="text-center">Qtd. Contatos</th>
                                            <th class="text-center">Variação
                                                @if(!empty($variationPeriods))
                                                    <div class="small text-muted">({{ $variationPeriods }})</div>
                                                @endif
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($tags as $tag)
                                            <tr>
                                                <td>
                                                    <span >
                                                        {{ $tag->name }}
                                                    </span>
                                                </td>
                                                <td class="text-center fw-bold">
                                                    {{ $tag->contacts_tags_count }}
                                                </td>
                                                <td class="text-center">
                                                    @php
                                                        $variationType = $tag->variation_type ?? 'neutral';
                                                        $variationPercentage = $tag->variation_percentage ?? 0;

                                                        if ($variationType === 'positive') {
                                                            $textColor = '#008000';
                                                            $icon = 'bi-arrow-up-circle-fill';
                                                        } elseif ($variationType === 'negative') {
                                                            $textColor = '#dc3545';
                                                            $icon = 'bi-arrow-down-circle-fill';
                                                        } else {
                                                            $textColor = '#ffc107';
                                                            $icon = 'bi-exclamation-circle-fill';
                                                        }
                                                    @endphp
                                                    <span style="color: {{ $textColor }}; font-weight: bold; display: inline-flex; align-items: center; gap: 6px;">
                                                        <i class="bi {{ $icon }}"></i>
                                                        {{ abs($variationPercentage) }}%
                                                    </span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        {{-- MODO LISTA (CARDS) --}}
                    @elseif($viewMode === 'list')
                        <div class="row">
                            @foreach ($tags as $tag)
                                @php
                                    $variationType = $tag->variation_type ?? 'neutral';
                                    $variationPercentage = $tag->variation_percentage ?? 0;

                                    if ($variationType === 'positive') {
                                        $textColor = '#008000';
                                        $icon = 'bi-arrow-up-circle-fill';
                                    } elseif ($variationType === 'negative') {
                                        $textColor = '#dc3545';
                                        $icon = 'bi-arrow-down-circle-fill';
                                    } else {
                                        $textColor = '#ffc107';
                                        $icon = 'bi-exclamation-circle-fill';
                                    }
                                @endphp
                                <div class="col-md-3 mb-3">
                                    <div class="card h-100 border-start border-4"
                                        style="border-left-color: {{ $tag->color ?? 'blue' }} !important;">
                                        <div class="card-body">
                                            <h5 class="card-title">{{ $tag->name }}</h5>
                                            <p class="card-text text-muted">
                                                <i class="bi bi-people-fill"></i>
                                                {{ $tag->contacts_tags_count }} contatos vinculados
                                            </p>
                                            <div class="mt-3">
                                                <span style="color: {{ $textColor }}; font-weight: bold; display: inline-flex; align-items: center; gap: 6px;">
                                                    <i class="bi {{ $icon }}"></i>
                                                    {{ abs($variationPercentage) }}%
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                </div>
                {{-- @include('livewire.companies.source-tag') --}}

