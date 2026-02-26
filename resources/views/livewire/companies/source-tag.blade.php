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
                                            <th class="text-end">Ações</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($tags as $tag)
                                            <tr>
                                                <td>
                                                    <span class="badge"
                                                        style="background-color: {{ $tag->color ?? '#ccc' }}">
                                                        {{ $tag->name }}
                                                    </span>
                                                </td>
                                                <td class="text-center fw-bold">
                                                    {{ $tag->contacts_tags_count }}
                                                </td>
                                                <td class="text-end">
                                                    <button class="btn btn-sm btn-light"><i
                                                            class="bi bi-pencil"></i></button>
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
                                <div class="col-md-3 mb-3">
                                    <div class="card h-100 border-start border-4"
                                        style="border-left-color: {{ $tag->color ?? 'blue' }} !important;">
                                        <div class="card-body">
                                            <h5 class="card-title">{{ $tag->name }}</h5>
                                            <p class="card-text text-muted">
                                                <i class="bi bi-people-fill"></i>
                                                {{ $tag->contacts_tags_count }} contatos vinculados
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                </div>
                @include('livewire.companies.source-tag')

