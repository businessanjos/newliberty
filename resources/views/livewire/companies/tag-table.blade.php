<div class="container-fluid mt-4" wire:poll.15s x-data="{ currentTab: 'gestao' }">

    <div class="row mb-3">
        <div class="col-md-8 d-flex align-items-center">
            <i class="bi bi-stars color-ryko fs-3 me-2 "></i>
            <h1 class="fw-semibold fs-18 mb-0">Etiquetas</h1>
        </div>

    </div>
    <div>
        <p>Gerencie suas etiquetas e visualize métricas de desempenho</p>
    </div>

    <div class="d-inline-flex tag-custom-bg-dark">
        <input type="radio" class="btn-check" name="seletor_etiquetas" id="opt-gestao" value="gestao" x-model="currentTab">
            <label class="btn tag-btn-custom" for="opt-gestao">
                <i class="bi bi-tag me-2"></i> Gestão de Etiquetas
            </label>

        <input type="radio" class="btn-check" name="seletor_etiquetas" id="opt-painel" value="painel" x-model="currentTab">
            <label class="btn tag-btn-custom" for="opt-painel">
                <i class="bi bi-tags me-2"></i> Painel de Etiquetas
            </label>
    </div>

<div id="conteudo-tag" x-show="currentTab === 'gestao'">

    <div class="row mb-4 mt-4">
        <div class="col-md-3">
            <div class="card shadow-sm p-4 border-0 d-flex justify-content-between custom-card-flowbit-orange">
                <h5 class="fw-bold mb-0">Total de Etiquetas</h5>
                <div class="d-flex justify-content-between align-items-center">
                    <h1>{{ $allTagsCount }}</h1>
                    <i class="bi bi-tags fs-3 ms-2" style="color: #FFA500"></i>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm p-4 border-0 custom-card-flowbit-green">
                <h5 class="fw-bold mb-0">Uso total</h5>
                <div class="d-flex justify-content-between align-items-center">
                    <h1>{{ $allTagsUsageCount->sum('contacts_tags_count') }}</h1>
                    <i class="bi bi-bar-chart-line fs-3 ms-2" style="color: #008000"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm p-4 border-0 custom-card-flowbit-blue">
                <h5 class="fw-bold mb-0">Mais Usada</h5>
                <div class="d-flex justify-content-between align-items-center">
                    <h1>{{ $mostUsedTag->name }}</h1>
                    <i class="bi bi-graph-up-arrow fs-3 ms-2" style="color: #006eff"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm p-4 border-0 custom-card-flowbit-purple">
                <h5 class="fw-bold mb-0">Categorias Mosaic</h5>
                <div class="d-flex justify-content-between align-items-center">
                    <h1>7</h1>
                    <i class="bi bi-activity fs-3 ms-2" style="color: #cc00ff"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12 d-flex justify-content-start mt-3">
            <input class="form-control w-75 mx-3" wire:model.live="search" type="search"
                placeholder="Busca nome ou palavra chave.">
            <a href="javascript:void(0)" class="btn btn-icon " style="background-color: #FFA500" wire:click="openModal">
                <i class='ni ni-fat-add'></i> <b> Nova Etiqueta</b>
            </a>
        </div>
    </div>

    <div class="row mb-3 mt-4">
        <div class="col-md-12">
            <div class="card shadow-sm p-4 border-0 d-flex justify-content-between custom-card-flowbit-orange">
                <div class=" w-100 d-flex align-items-start ">
                    <i class="bi bi-tags-fill fs-3 ms-2"
                        style="width:35px; height:35px; color:#f69800; font-size:18px;"></i>
                    <div class="d-flex flex-column w-100 align-items-start mt-1">
                        <strong>Metodologia MOSAIC</strong>
                        <span class="text-muted small">
                            Cada seção do MOSAIC representa um fragmento da verdade sobre o lead
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="table-responsive p-3  ">

        @if (session()->has('message'))
            <div class="alert alert-success">
                {{ session('message') }}
            </div>
        @endif

        <div class="accordion" id="tagAccordion">
            @forelse ($groupedTags as $type => $tags)
            @php
            switch ($type) {
            case 0: $label = 'M - Matriz de Origem'; $icon = 'fa-regular fa-hashtag'; break;
            case 1: $label = 'O - Observação Emocional'; $icon = 'fa-regular fa-eye'; break;
            case 2: $label = 'S - Sinais de Ação'; $icon = 'fa-solid fa-arrow-trend-up'; break;
            case 3: $label = 'A - Aceleração'; $icon = 'fa-regular fa-heart'; break;
            case 4: $label = 'I - Índice de Fit'; $icon = 'fa-sharp fa-solid fa-record-vinyl'; break;
            case 5: $label = 'C - Classificação Final'; $icon = 'fa-regular fa-comment-dots'; break;
            case 6: $label = 'QP - Qualificação Personalizada'; $icon = 'fa-solid fa-user'; break;
            default: $label = 'Não informado'; $icon = 'ni ni-tag'; break;
            }

            $badgeCount = count($tags);
            $usageCount = $tags->sum('contacts_tags_count');
            @endphp

            <div class="accordion-item mb-4 mt-3 rounded shadow-sm">

                <h2 class="accordion-header" id="heading-{{ $loop->index }}">
                    <button
                        class="custom-accordion-tag accordion-button collapsed bg-ryko-acordion w-100 d-flex align-items-start "
                        style="border-radius: 10px; padding: 1%;" type="button" data-bs-toggle="collapse"
                        data-bs-target="#collapse-{{ $loop->index }}" aria-expanded="true"
                        aria-controls="collapse-{{ $loop->index }}">

                        <i class="{{ $icon }} custom-icon-tags d-flex justify-content-center align-items-center rounded mt-3 ms-2 me-2"
                            style="width:35px; height:35px; color:#f69800; "></i>

                        <div class="d-flex flex-column w-100 align-items-start mt-1">
                            <strong>{{ $label }}</strong>
                            <span class="text-nowrap text-muted small">
                                {{ $badgeCount }} {{ Str::plural('etiqueta', $badgeCount) }} -
                                {{ $usageCount }} {{ Str::plural('Uso', $usageCount) }}
                            </span>
                        </div>
                        {{-- <i id="chevron" class="bi bi-chevron-down ms-auto"></i> --}}
                    </button>
                </h2>

                <div id="collapse-{{ $loop->index }}" class="accordion-collapse  collapse "
                    aria-labelledby="heading-{{ $loop->index }}" data-bs-parent="#tagAccordion"
                    wire:ignore.self>
                    <div class="accordion-body p-0 mt-2">
                        <table class="table table-hover table-striped text-nowrap mb-0">
                            <thead>
                                <tr>
                                    <th>Nome</th>
                                    <th style="font-size: 14px">Origem do Lead ou Qualificação</th>
                                    <th style="font-size: 14px">Uso</th>
                                    @if ($loop->index == 0 || $loop->index == 6)
                                    <th class="text-center w-100px">Ações</th>
                                    @endif

                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($tags as $tag)
                                <tr wire:key="tags{{ $tag->id }}">
                                    <td>
                                        <span class="badge badge-subtle bg-{{ $tag->color }}" style="font-size: 14px;">
                                            {{ $tag->name }}
                                        </span>

                                    </td>
                                    <td style="font-size: 16px">
                                        @if ($tag->type == 0)
                                        {{ Str::limit($tag->keyword ?? 'não informado', 30) }}
                                        @else
                                        {{ Str::limit($tag->context ?? 'não informado', 50) }}
                                        @endif
                                    </td>
                                    <td>
                                        {{ $tag->contacts_tags_count }}
                                    </td>
                                    @if ($tag->created_by == 0)

                                    <td class="text-center">
                                        <div class="hstack gap-2 justify-content-center">
                                            <a href="javascript:void(0)" class="btn btn-sm btn-outline-light"
                                                wire:click="openModal({{ $tag->id }})">
                                                <i class="fa-solid fa-pencil"></i>
                                            </a>

                                            <button data-id="{{ $tag->id }}" wire:click="delete"
                                                class="btn btn-sm btn-outline-danger btn-delete-item-tag"
                                                title="Excluir Etiqueta" data-bs-toggle="tooltip">
                                                <i class="fa-solid fa-trash" title="Excluir"></i>
                                            </button>
                                        </div>
                                    </td>

                                    @endif
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @empty
            <p class="text-center mt-3">Nenhuma etiqueta encontrada.</p>
            @endforelse
        </div>
    </div>

    <div wire:ignore.self class="modal fade" id="tagModal" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content" style="border: 1px solid #ccc;">
                <div class="modal-header">
                    <h5 class="modal-title">{{ $tagId ? 'Editar Etiqueta' : 'Nova Etiqueta' }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form wire:submit.prevent="save">

                        <div class="row gy-4 align-items-end"
                            x-data="{
                                tipoMensagem: @entangle('type'),
                                distribution_automatic: @entangle('distribution_automatic')
                            }">

                            {{-- Nome --}}
                            <div class="col-12 mb-3">
                                <label for="name" class="form-label">Nome</label>
                                <span class="required"></span>
                                <input type="text" class="form-control" id="name" wire:model.defer="name"
                                    placeholder="Ex: Digite o nome da etiqueta">
                                @error('name') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>

                            {{-- Cor --}}
                            <div class="col-12 mb-3">
                                <label for="color" class="form-label">Cor</label>
                                <span class="required"></span>
                                <select class="form-control" id="color" wire:model.defer="color">
                                    <option value="">Selecione uma cor</option>
                                    <option value="primary">Azul</option>
                                    <option value="success">Verde</option>
                                    <option value="danger">Vermelho</option>
                                    <option value="warning">Amarelo</option>
                                    <option value="info">Ciano</option>
                                    <option value="dark">Preto</option>
                                    <option value="pink">Rosa</option>
                                </select>
                                @error('color') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>

                            {{-- Tipo de Mensagem --}}
                            <div class="col-12 mb-3">
                                <label for="tipo_mensagem" class="form-label">Tipo de Mensagem</label>
                                <span class="required"></span>

                                <select id="tipo_mensagem" class="form-control" x-model="tipoMensagem">
                                    <option value="">Selecione</option>
                                    <option value="0">Origem do Lead</option>
                                    <option value="6">Qualificação</option>
                                </select>
                                @error('type') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>


                            <div x-cloak x-show="String(tipoMensagem) === '0'" class="mt-3 col-12 mb-3">
                                <label for="keyword" class="form-label">Palavra chave</label>
                                <span class="required"></span>
                                <input type="text" class="form-control" id="keyword" wire:model.defer="keyword"
                                    placeholder="Ex: Olá vim pelo Instagram">
                                @error('keyword') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>

                            <template x-if="String(tipoMensagem) !== '0' && tipoMensagem">
                                <div class="col-12 mt-3 mb-3">
                                    <div class="row gy-3 ">
                                        <div class="col-12">
                                            <label for="context" class="form-label">Contexto</label>
                                            <span class="required"></span>
                                            <textarea wire:model.defer="context" class="form-control"
                                                placeholder="Ex: Atribuir a tag, quando o cliente falar sobre emagrecimento."
                                                id="context" rows="4"></textarea>
                                            @error('context') <span class="text-danger">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                </div>
                            </template>

                            {{-- Checkbox de Distribuição --}}
                            <div class="col-12 mt-3 mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" style="border: 1px solid #f69800"
                                        type="checkbox"
                                        value="1"
                                        id="distribution_automatic"
                                        x-model="distribution_automatic">
                                    <label for="distribution_automatic">
                                        Distribuir automaticamente
                                    </label>
                                </div>
                            </div>

                            <div x-show="distribution_automatic" x-transition class="col-12 mb-3" wire:ignore
                                x-data="{ selectedUsers: @entangle('selectedUsers') }"
                                x-init="
                                    $nextTick(() => {
                                        let select = $('#select-users');

                                        select.select2({
                                            width: '100%',
                                            placeholder: 'Selecione os usuários',
                                            allowClear: true,
                                            dropdownParent: $('#tagModal .modal-content')
                                        });

                                        select.val(selectedUsers).trigger('change.select2');

                                        select.on('change', function (e) {
                                            var data = $(this).val();
                                            selectedUsers = data;
                                        });

                                        $watch('selectedUsers', (value) => {
                                            let current = select.val();
                                            if (JSON.stringify(current) !== JSON.stringify(value)) {
                                                select.val(value).trigger('change.select2');
                                            }
                                        });
                                    });">
                                <label for="select-users" class="form-label">Selecionar Usuários</label>
                                <span class="required"></span>

                                <select id="select-users" wire:model.defer="selectedUsers" class="form-control" multiple style="display:none; width: 100%">
                                    @foreach($users as $user)
                                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                                    @endforeach
                                </select>

                                <div class="form-check mt-3">
                                    <input class="form-check-input"
                                        type="checkbox"
                                        value="1"
                                        id="ia_checked"
                                        wire:model.defer="ia_checked">
                                    <label class="form-check-label" for="ia_checked">
                                        Manter na IA
                                    </label>
                                </div>
                        </div>

                        </div>

                        <div class="d-flex justify-content-end mt-4">
                            <button type="button" class="btn btn-light me-3" data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-primary">Salvar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    </div>
    <div id="conteudo-painel" x-show="currentTab === 'painel'" x-cloak>
        <livewire:companies.tag-panel />
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('livewire:init', function () {
        $(document).on('click', '.btn-delete-item-tag', function (e) {
            e.preventDefault();
            const $this = $(this);

            Swal.fire({
                title: 'Você tem certeza?',
                text: "Você realmente deseja remover esse registro?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Sim',
                cancelButtonText: 'Não'
            }).then((result) => {
                if (result.isConfirmed) {
                    @this.set('itemId', $this.data('id'));
                    @this.dispatch('delete');
                }
            });
        });

    });

    // document.querySelectorAll('.accordion-button').forEach(button => {
    //     const chevron = button.querySelector('#chevron');
    //     const collapseId = button.getAttribute('data-bs-target');
    //     const collapseEl = document.querySelector(collapseId);

    //     collapseEl.addEventListener('shown.bs.collapse', () => {
    //         chevron.classList.add('rotated');
    //     });

    //     collapseEl.addEventListener('hidden.bs.collapse', () => {
    //         chevron.classList.remove('rotated');
    //     });
    // });
    document.addEventListener("DOMContentLoaded", function () {
        window.addEventListener('show-tag-modal', () => {
            let modal = new bootstrap.Modal(document.getElementById('tagModal'));
            modal.show();
        });
        window.addEventListener('hide-tag-modal', () => {
            let modalEl = document.getElementById('tagModal');
            let modal = bootstrap.Modal.getInstance(modalEl);
            modal.hide();
        });
    });

</script>

<style>
    [x-cloak] { display: none !important; }
    .select2-container {
        z-index: 9999 !important;
    }

    [x-cloak] { display: none !important; }
    .select2-container--open {
        z-index: 99999 !important;
    }

    [x-cloak] { display: none !important; }
    .select2-container .select2-dropdown {
        z-index: 999999 !important;
    }
</style>

@endpush
