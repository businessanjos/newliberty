<div x-data="{ templateId: $wire.entangle('templateId').live, phoneNumber: $wire.entangle('phoneNumber') }">

    <div class="row mb-3 align-items-end">
        <div class="col-md-2">
            <label class="mb-1">Pesquisar</label>
            <input class="form-control" wire:model.live="search" type="search" placeholder="Pesquisar pelo nome ">
        </div>

        <div class="col-md-2">
            <label for="status" class="mb-1">Canal</label>
            <select wire:model.live="channel" class="form-control form-control-alternative select2init">
                <option value="">Todos</option>
                <option value="0">Web</option>
                <option value="1">Oficial</option>
            </select>
        </div>

        <div class="col-md-2">
            <label for="status" class="mb-1">Status</label>
            <select wire:model.live="status" class="form-control form-control-alternative select2init">
                <option value="">Todos</option>
                <option value="1">Ativo</option>
                <option value="0">Inativo</option>
            </select>
        </div>

        <div class="col-md-2">
            <label class="mb-1">Tipo do template</label>
            <select wire:model.live="type" class="form-control form-control-alternative select2init">
                <option value="">Todos</option>
                <option value="1">Campanha</option>
                <option value="2">Follow Up</option>
                <option value="3">Lembrete de consulta</option>
                <option value="4">Confirmação de presença</option>
                <option value="5">Mensagens rápidas</option>
            </select>
        </div>

        <div class="col-md-4 d-flex justify-content-end">
            <a href="{{ route('templates.create') }}" class="btn btn-icon btn-primary btn-wave" data-bs-toggle="tooltip"
                data-bs-placement="top" title="Cadastrar template" style="font-size: 1.5rem">
                <i class='ni ni-fat-add'></i>
            </a>
        </div>
    </div>
    <div class="table-responsive ">
        <div class="table-responsive">
            <table class="table align-items-center table-flush" style="text-align: center">
                <thead>
                    <tr>
                        <th scope="col"> Canal </th>
                        <th scope="col"> Usuário Criação </th>
                        <th scope="col"> Nome </th>
                        <th scope="col"> Status </th>
                        <th scope="col"> Tipo do template</th>
                        <th scope="col"> Status Meta</th>
                        <th scope="col"> Categoria Meta </th>
                        <th scope="col"> Ações </th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($templates as $template)
                        <tr>
                            <td>
                                {{ $template->type }}
                            </td>
                            <td>
                                {{ $template->user?->name }}
                            </td>
                            <td title="{{ $template->description ?? 'Sem nome' }}"
                                style="max-width: 20ch; overflow: hidden; text-overflow: ellipsis;">
                                {{ $template->description ?? 'Sem nome' }}
                            </td>
                            <td>
                                {{ $template->status ? 'Ativo' : 'Inativo' }}
                            </td>
                            <td>
                                {{ $template->templateType->description }}
                            </td>
                            <td>
                                {{ $template->meta_status ?? 'Sem informações' }}
                            </td>
                            <td>
                                {{ $template->meta_category ?? 'Sem informações' }}
                            </td>
                            <td>
                                @if ($template->meta_status == \App\Enums\TemplateStatusEnum::APPROVED->value && $template->status)
                                    <button type="button" data-toggle="modal" data-target="#modalMsg"
                                        class="btn btn-outline-light btn-sm" title="Enviar mensagem teste"
                                        wire:click="setModalTemplate({{ $template->id }}, 'meta')">
                                        <i class="fa fa-paper-plane"></i>
                                    </button>
                                @endif

                                @if ($template->status && $template->type == 'Web')
                                    <button type="button" data-toggle="modal" data-target="#modalMsgEvo"
                                        class="btn btn-outline-light btn-sm" title="Enviar mensagem teste"
                                        wire:click="setModalTemplate({{ $template->id }}, 'web')">
                                        <i class="fa fa-paper-plane"></i>
                                    </button>
                                @endif

                                @if ($template->type == 'Web')
                                    <a type="button" class="btn btn-outline-light btn-sm" title="Editar"
                                        href="{{ route('templates.edit', $template->id) }}">
                                        <i class="fa fa-pencil"></i>
                                    </a>
                                @endif

                                <div class="d-inline mr-1 position-relative">
                                    <button type="button" class="btn btn-sm btn-outline-light"
                                        wire:click="setModalTemplate({{ $template->id }} , '{{ $template->type }}')"
                                        data-toggle="modal" data-target="#modalViewTemplate">
                                        <i class="fa-solid fa-eye" title="Visualizar"></i>
                                    </button>
                                    @if (
                                        !$template->status &&
                                            !is_null($template->reason) &&
                                            $template->meta_status == \App\Enums\TemplateStatusEnum::APPROVED->value)
                                        <span class="position-absolute r-0 badge badge-pill badge-danger"
                                            style="right: 1px; top: -15px;">!</span>
                                    @endif
                                </div>
                                @if ($template->meta_status)
                                    <form id="deleteTemplate-meta-{{ $template->id }}" class="d-none"
                                        action="{{ route('templates.destroy', $template->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                @else
                                    <form id="deleteTemplate-evo-{{ $template->id }}" class="d-none"
                                        action="{{ route('templates.destroyEvo', $template->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                @endif

                                <button
                                    onclick="deleteTemplate({{ $template->id }}, {{ $template->meta_status ? "'meta'" : "'evo'" }})"
                                    class="btn btn-outline-warning btn-sm" title="Excluir Template">
                                    <i class="fa-solid fa-remove"></i>
                                </button>

                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">Você ainda não possui nenhum template cadastrado!</td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>
        @if (!is_null($templates))
            <div class="row justify-content-end m-0">
                {{ $templates->links() }}
            </div>
        @endif
    </div>

    <div wire:ignore.self class="modal fade" id="modalViewTemplate" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h3>Preview do Template</h3>
                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    @if ($choosedTemplate)
                        {{-- Preview estilo WhatsApp --}}
                        <div class="custom-card overflow-auto p-0 m-0 d-flex justify-content-start flex-column mx-auto"
                            style="height: 500px; border-radius:50px; overflow-x: hidden !important; max-width: 400px;">

                            {{-- Header WhatsApp --}}
                            <div class="d-flex align-content-center"
                                style="min-height:70px; width: 100%; background-color:#144D37;">
                                <div class="row m-0 w-100 align-content-center">
                                    <div class="col-1 d-flex align-content-center flex-wrap" style="font-size: 1rem">
                                        <i class="fa fa-arrow-left text-white" aria-hidden="true"></i>
                                    </div>
                                    <div class="col-2">
                                        <span class="avatar avatar-sm rounded-circle"
                                            style="width: 36px; height:36px;">
                                            <img alt="..."
                                                src="https://applicativaliberty.s3.amazonaws.com/uploads/profile.png">
                                        </span>
                                    </div>
                                    <div class="col-6 d-flex align-content-center justify-content-center flex-wrap">
                                        <h2 class="text-white">Maria da Silva</h2>
                                    </div>
                                    <div class="col-2 d-flex align-content-center justify-content-center flex-wrap">
                                        <i class="fa fa-ellipsis-v" style="font-size: 1rem" aria-hidden="true"></i>
                                    </div>
                                </div>
                            </div>

                            {{-- Message Body --}}
                            <div class="chat_box_body_other fw-bold p-0 ml-3" style="width: 300px;"
                                id="previous_message">
                                <div style="min-height: 3.5rem;" class="p-3" x-cloak>
                                    @if ($choosedTemplate->header_text)
                                        <b>
                                            <span
                                                style="display:block; font-size: 1.5rem; font-weight:bold; color:black;">
                                            </span>
                                        </b>
                                    @endif
                                    {{-- Mídia --}}
                                    @if ($choosedTemplate->header_midia)
                                        <div class="rounded mb-2">
                                            @if ($choosedTemplate->header_format === 'IMAGE')
                                                <img style="max-width:100%"
                                                    src="{{ Storage::disk('s3')->url($choosedTemplate->header_midia) }}">
                                            @elseif($choosedTemplate->header_format === 'VIDEO')
                                                <video controls style="width: 100%; height:340px;">
                                                    <source
                                                        src="{{ Storage::disk('s3')->url($choosedTemplate->header_midia) }}"
                                                        type="video/mp4">
                                                </video>
                                            @elseif($choosedTemplate->header_format === 'DOCUMENT')
                                                <div class="text-center">
                                                    <i class="fa-solid fa-file-pdf"
                                                        style="font-size: 10rem; color:red;"></i>
                                                </div>
                                            @elseif($choosedTemplate->header_format === 'AUDIO')
                                                <div class="text-center p-3">
                                                    <audio controls style="width: 100%;">
                                                        <source
                                                            src="{{ Storage::disk('s3')->url($choosedTemplate->header_midia) }}"
                                                            type="audio/mpeg">
                                                    </audio>
                                                </div>
                                            @endif
                                        </div>
                                    @endif

                                    {{-- Corpo da mensagem --}}
                                    <span style="display:block; font-size: 1.4rem; font-weight:400; color:black;">
                                        {!! nl2br(e($this->replaceVariables($choosedTemplate->body_text))) !!}
                                    </span>
                                    <span style="display:block; font-size: 1.4rem; font-weight:400; color:black;">
                                        {!! nl2br(e($this->replaceVariables($choosedTemplate->data_consulta))) !!}
                                    </span>
                                    <span style="display:block; font-size: 1.4rem; font-weight:400; color:black;">
                                        {!! nl2br(e($this->replaceVariables($choosedTemplate->hora_consulta))) !!}
                                    </span>

                                    {{-- Botões --}}
                                    @if ($choosedTemplate->buttons)
                                        @php
                                            $buttons = is_string($choosedTemplate->buttons)
                                                ? json_decode($choosedTemplate->buttons, true)
                                                : $choosedTemplate->buttons;
                                        @endphp

                                        @if (is_array($buttons) && count($buttons) > 0)
                                            <div class="mt-2">
                                                @foreach ($buttons as $button)
                                                    <div class="p-2 border-top d-flex justify-content-center"
                                                        style="border-color: #9a9a9a !important">
                                                        @if (isset($button['type']) && $button['type'] === 'QUICK_REPLY')
                                                            <div>
                                                                <i class="ni ni-curved-next mr-2"
                                                                    style="color:#00a5f4; transform: scaleX(-1);"></i>
                                                                <span
                                                                    style="color:#00a5f4">{{ $button['text'] ?? '' }}</span>
                                                            </div>
                                                        @elseif(isset($button['type']) && $button['type'] === 'URL')
                                                            <div>
                                                                <i class="bi bi-box-arrow-up-right icon-strong mr-2"
                                                                    style="color:#00a5f4; font-weight:bolder;"></i>
                                                                <span
                                                                    style="color:#00a5f4">{{ $button['text'] ?? '' }}</span>
                                                            </div>
                                                        @endif
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endif
                                    @endif

                                </div>
                            </div>
                        </div>

                        {{-- Informações adicionais abaixo do preview --}}
                        <div class="mt-4">
                            <h5>Informações do Template</h5>
                            <hr class="mt-1 mb-4">
                            <div class="row">
                                @if (isset($choosedTemplate->meta_name))
                                    <div class="col-md-6 mb-2">
                                        <strong>Nome na Meta:</strong> {{ $choosedTemplate->meta_name }}
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <strong>Status Meta:</strong>
                                        @if ($choosedTemplate->meta_status == \App\Enums\TemplateStatusEnum::APPROVED->value)
                                            <span
                                                class="badge badge-subtle bg-success">{{ $choosedTemplate->meta_status }}</span>
                                        @elseif($choosedTemplate->meta_status == \App\Enums\TemplateStatusEnum::PENDING->value)
                                            <span
                                                class="badge badge-subtle bg-warning">{{ $choosedTemplate->meta_status }}</span>
                                        @elseif ($choosedTemplate->meta_status == \App\Enums\TemplateStatusEnum::REJECTED->value)
                                            <span
                                                class="badge badge-subtle bg-danger">{{ $choosedTemplate->meta_status }}</span>
                                        @endif
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <strong>Categoria:</strong> {{ $choosedTemplate->meta_category }}
                                @endif
                            </div>
                            <div class="col-md-6 mb-2">
                                <strong>Tipo:</strong> {{ $choosedTemplate->templateType->description ?? 'N/A' }}
                            </div>
                            <div class="col-md-6 mb-2">
                                <strong>Status:</strong>
                                @if ($choosedTemplate->status)
                                    <span class="badge badge-subtle bg-success">
                                        Ativo
                                    </span>
                                @else
                                    <span class="badge badge-subtle bg-danger">
                                        Inativo
                                    </span>
                                @endif
                            </div>
                        </div>

                        @if (isset($choosedTemplate->meta_name) &&
                                !$choosedTemplate->status &&
                                !is_null($choosedTemplate->reason) &&
                                $choosedTemplate->meta_status == \App\Enums\TemplateStatusEnum::APPROVED->value)
                            <div class="alert
                                        alert-danger mt-3">
                                <h6><strong>Razão da desativação:</strong></h6>
                                <p class="mb-0">{{ $choosedTemplate->reason }}</p>
                            </div>
                            <button class="btn btn-primary btn-block"
                                wire:click="activeTemplate({{ $choosedTemplate->id }})">
                                <i class="fa fa-check"></i> Ativar Template
                            </button>
                        @endif
                </div>
            @else
                <div class="alert alert-warning">
                    Template não encontrado.
                </div>
                @endif
            </div>
        </div>
    </div>
</div>


<div wire:ignore.self class="modal fade" id="modalMsg" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Enviar mensagem teste
                    <br>
                    <small>Essas mensagens poderão ter um custo na meta</small>
                </h3>
                <button type="button btn-primary" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                @if (session('errorMeta'))
                    <div class="alert alert-danger" role="alert">
                        {{ session('errorMeta') }}
                    </div>
                @endif

                @if (session('successMeta'))
                    <div class="alert alert-success" role="alert">
                        {{ session('successMeta') }}
                    </div>
                @endif

                @if (isset($choosedTemplate))
                    <form wire:submit="send">
                        <div class="row">
                            <div class="col-6">
                                <label for="metaTemplates">Templates</label>
                                <input type="text" class="form-control"
                                    value="{{ $choosedTemplate->description }}" readonly>
                            </div>
                            <div class="col-6">
                                <label for="phoneNumber">Número</label>
                                <input x-model="phoneNumber" wire:model="phoneNumber" class="form-control"
                                    type="text" id="phoneNumber" name="phoneNumber" x-mask="(99) 99999-9999">
                            </div>
                        </div>
                        <div class="row mt-0 p-3 justify-content-center">
                            <button type="submit" class="btn btn-primary" style="font-size: 1rem"
                                title="Enviar mensagem teste" wire:loading.disabled wire:target='send'>
                                <span wire:loading wire:target='send'>
                                    <x-loading.spinner wire:loading.class='rotate-show' wire:target='send' />
                                </span>
                                <span wire:loading.remove wire:target='send'>
                                    Enviar
                                </span>
                            </button>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>

<div wire:ignore.self class="modal fade" id="modalMsgEvo" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Enviar mensagem teste
                    <br>
                    <small>Essas mensagens poderão ter um custo na meta</small>
                </h3>
                <button type="button btn-primary" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                @if (session('errorMeta'))
                    <div class="alert alert-danger" role="alert">
                        {{ session('errorMeta') }}
                    </div>
                @endif

                @if (session('successMeta'))
                    <div class="alert alert-success" role="alert">
                        {{ session('successMeta') }}
                    </div>
                @endif

                @if (isset($choosedTemplate))
                    <form wire:submit="sendEvo">

                        <div class="row">
                            <div class="col-6">
                                <label for="metaTemplates">Templates</label>
                                <input type="text" class="form-control"
                                    value="{{ $choosedTemplate->description }}" readonly>
                            </div>
                            <div class="col-6">
                                <label for="phoneNumber">Número</label>
                                <input x-model="phoneNumber" wire:model="phoneNumber" class="form-control"
                                    type="text" id="phoneNumber" name="phoneNumber" x-mask="(99) 99999-9999">
                            </div>
                        </div>
                        <div class="row mt-0 p-3 justify-content-center">
                            <button type="submit" class="btn btn-primary" style="font-size: 1rem"
                                title="Enviar mensagem teste" wire:loading.disabled wire:target='sendEvo'>
                                <span wire:loading wire:target='sendEvo'>
                                    <x-loading.spinner wire:loading.class='rotate-show' wire:target='sendEvo' />
                                </span>
                                <span wire:loading.remove wire:target='sendEvo'>
                                    Enviar
                                </span>
                            </button>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
    function deleteTemplate(id, type) {
        Swal.fire({
            title: 'Você tem certeza?',
            text: "Você realmente deseja remover o template " + id + "?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Sim',
            cancelButtonText: 'Não'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('deleteTemplate-' + type + '-' + id).submit();
            }
        });
    }
</script>

</div>
