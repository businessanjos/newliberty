<div>
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-end mb-3">

            <div>
                <h1 class="fw-semibold fs-18 mb-0">Painel de Etiquetas</h1>
                <p class="text-muted mb-0 clamp(0.9rem, 3vw + 0.5rem, 2rem)" >Origem & Qualificação</p>
            </div>

            <div class="d-flex" style="gap: 2px;">

                {{-- BOTÃO 1: DIAS --}}
                <div class="dropdown">
                    <button class="btn dropdown-toggle custom-flt-tag-bg" type="button" data-bs-toggle="dropdown"
                        aria-expanded="false">
                        <i class="bi bi-calendar4 me-2"></i>
                        <span>{{ $days }} dias</span>
                    </button>

                    <ul class="dropdown-menu dropdown-filter">
                        {{-- Opção 7 Dias --}}
                        <li>
                            <a class="dropdown-item {{ $days == 7 ? 'active' : '' }}" href="#"
                                wire:click.prevent="setDays(7)">
                                7 dias
                            </a>
                        </li>

                        {{-- Opção 30 Dias --}}
                        <li>
                            <a class="dropdown-item {{ $days == 30 ? 'active' : '' }}" href="#"
                                wire:click.prevent="setDays(30)">
                                30 dias
                            </a>
                        </li>

                        {{-- Opção 90 Dias --}}
                        <li>
                            <a class="dropdown-item {{ $days == 90 ? 'active' : '' }}" href="#"
                                wire:click.prevent="setDays(90)">
                                90 dias
                            </a>
                        </li>
                    </ul>
                </div>

                {{-- BOTÃO 2: ORDENAÇÃO (Mantido layout) --}}
                <div class="dropdown">
                    <button class="btn dropdown-toggle custom-flt-tag-bg" type="button" data-bs-toggle="dropdown"
                        aria-expanded="false">
                        <i class="bi bi-arrow-down-up me-2"></i>
                        <span>
                            @switch($orderBy)
                                @case('quantity')
                                    Por quantidade
                                @break

                                @case('growth')
                                    Maior crescimento
                                @break

                                @case('drop')
                                    Maior queda (Queda)
                                @break

                                @default
                                    Por quantidade
                            @endswitch
                        </span>
                    </button>
                    <ul class="dropdown-menu">
                        {{-- Opção 1: Por Quantidade (Total Geral) --}}
                        <li>
                            <a class="dropdown-item {{ $orderBy == 'quantity' ? 'active' : '' }}" href="#"
                                wire:click.prevent="setOrder('quantity')">
                                 Por quantidade total
                            </a>
                        </li>

                        {{-- Opção 2: Maior Crescimento (Período DESC) --}}
                        <li>
                            <a class="dropdown-item {{ $orderBy == 'growth' ? 'active' : '' }}" href="#"
                                wire:click.prevent="setOrder('growth')">
                                Maior crescimento
                            </a>
                        </li>

                        {{-- Opção 3: Maior Queda / Menos Entradas (Período ASC) --}}
                        <li>
                            <a class="dropdown-item {{ $orderBy == 'drop' ? 'active' : '' }}" href="#"
                                wire:click.prevent="setOrder('drop')">
                               Maior queda
                            </a>
                        </li>

                </div>

                {{-- BOTÃO 3: ALTERAR LAYOUT (LISTA / TABELA) --}}
                <button
                    class="btn custom-flt-tag-bg"
                    type="button"
                    wire:click="changeViewMode('{{ $viewMode === 'list' ? 'table' : 'list' }}')"
                    title="{{ $viewMode === 'list' ? 'Ver em Tabela' : 'Ver em Lista' }}">

                    @if($viewMode === 'list')
                        <i class="bi bi-grid-fill"></i>
                    @else
                        <i class="bi bi-list-ul"></i>
                    @endif
                </button>

                {{-- BOTÃO 4: FILTRO DE TAGS --}}
                <div class="dropdown">
                    <button class="btn custom-flt-tag-bg position-relative" type="button" id="btn-filtro-etiquetas"
                        data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false"
                        title="Filtrar etiquetas">

                        <i class="bi bi-funnel-fill" id="icone-filtro"></i>

                        {{-- Bolinha indicadora se houver filtro ativo --}}
                        @if (count($selectedTags) > 0)
                            <span
                                class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle">
                                <span class="visually-hidden">Filtro ativo</span>
                            </span>
                        @endif
                    </button>

                    <ul class="dropdown-menu dropdown-menu-end dropdown-filter p-0"
                        aria-labelledby="btn-filtro-etiquetas"
                        class="height: clamp(200px, auto, 400px);">

                        <li>
                            <h6
                                class="dropdown-header text-uppercase fw-bold border-bottom p-3 mb-0 d-flex justify-content-between align-items-center">
                                Filtrar Etiquetas
                                @if (count($selectedTags) > 0)
                                    <button class="btn btn-xs btn-link text-decoration-none text-danger p-0"
                                        wire:click="$set('selectedTags', [])">
                                        Limpar
                                    </button>
                                @endif
                            </h6>
                        </li>

                        <div class="p-2">
                            @forelse($availableTags as $option)
                                <li class="dropdown-item rounded">
                                    <div class="form-check w-100">
                                        {{-- O wire:model.live atualiza o array $selectedTags instantaneamente --}}
                                        <input class="form-check-input" type="checkbox" value="{{ $option->id }}"
                                            wire:model.live="selectedTags" id="tag-check-{{ $option->id }}">

                                        <label class="form-check-label d-flex align-items-center w-100"
                                            for="tag-check-{{ $option->id }}" style="cursor: pointer;">

                                            <span class="text-truncate">{{ $option->name }}</span>
                                        </label>
                                    </div>
                                </li>
                            @empty
                                <li class="p-3 text-center text-muted small">
                                    Nenhuma etiqueta encontrada.
                                </li>
                            @endforelse
                        </div>
                    </ul>
                </div>

            </div>
        </div>
    </div>
    @include('livewire.companies.tag-summary')
</div>
