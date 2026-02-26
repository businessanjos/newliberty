@extends('general.index', $setup)
@section('contenttop')

<div class="card-body">
    <div class="row">
        <div class="col-12">

            <!-- Groups modal -->
            <div class="modal fade" id="move-to-group-modal" tabindex="-1" role="dialog"
                aria-labelledby="moveToGroupModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="moveToGroupModalLabel">{{ __('Add to group') }}</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary"
                                data-dismiss="modal">{{ __('Close') }}</button>
                            <button type="button" class="btn btn-primary"
                                id="move-to-group-confirm">{{ __('Add') }}</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal fade" id="remove-from-group-modal" tabindex="-1" role="dialog"
                aria-labelledby="removeFromGroupModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="removeFromGroupModalLabel">{{ __('Remove from group') }}</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            @foreach ($setup['groups'] as $group)
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="groupremove"
                                    id="group-{{ $group->id }}" value="{{ $group->id }}">
                                <label class="form-check-label" for="group-{{ $group->id }}">
                                    {{ $group->name }}
                                </label>
                            </div>
                            @endforeach
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary"
                                data-dismiss="modal">{{ __('Close') }}</button>
                            <button type="button" class="btn btn-primary"
                                id="remove-from-group-confirm">{{ __('Remove') }}</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bulk action button, initially hidden -->
            <div id="bulk-action-button" style="display: none;" class="container-fluid text-left">

                <h5 class="mb-3">
                    <i class="ni ni-archive-2"></i>
                    Ações em Massa
                </h5>

                <div class="row mb-3 align-items-center">
                    <!-- Follow-up -->
                    <div class="col-md-3 d-flex align-items-center mb-2">
                        <span class="mr-2">Follow Up:</span>
                        <div class="btn-group btn-group-toggle d-flex flex-wrap" data-toggle="buttons">
                            <label id="follow-up-toggle" class="btn btn-outline-success btn-sm m-1">
                                <input type="radio" name="follow_up" autocomplete="off"> Ligado
                            </label>
                            <label id="follow-up-toggle-off" class="btn btn-outline-danger btn-sm m-1">
                                <input type="radio" name="follow_up" autocomplete="off"> Desligado
                            </label>
                        </div>
                    </div>

                    <!-- Tags -->
                    <div class="col-md-2 mb-2">
                        <span class="mr-2">Atribuir etiqueta: </span>
                        <select class="form-control form-control-sm" id="tags-atribute" name="tags">
                            <option value="" disabled selected>Selecione</option>
                            @foreach ($setup['tags'] as $tag)
                            <option value="{{ $tag->id }}">{{ $tag->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2 mb-2">
                        <span class="mr-2">Remover etiqueta: </span>
                        <select class="form-control form-control-sm" id="tags-remove" name="tags">
                            <option value="" disabled selected>Selecione</option>
                            @foreach ($setup['tags'] as $tag)
                            <option value="{{ $tag->id }}">{{ $tag->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Usuário -->
                    <div class="col-md-4 mb-2">
                        <span class="mr-2">Usuário atribuído: </span>
                        <div class="btn-group-toggle d-flex flex-wrap" id="assigned-user-group" data-toggle="buttons">
                            @foreach ($setup['users'] as $user)
                            <label class="btn btn-outline-primary btn-sm mb-1 mr-1">
                                <input type="radio" name="assigned_user" value="{{ $user->id }}" autocomplete="off">
                                {{ $user->name }}
                            </label>
                            @endforeach
                            <label class="btn btn-outline-secondary btn-sm mb-1 mr-1">
                                <input type="radio" name="assigned_user" value="" autocomplete="off">
                                Atribuir para IA
                            </label>
                        </div>
                    </div>
                </div>
                
            </div>
            <div class="d-flex flex-wrap align-items-center justify-content-start mb-3">
                    
                    <!-- Formulário de exibição por página -->
                    <form method="GET" id="perPageForm" class="form-inline">
                        <label for="perPage" class="mr-2">Exibir por página:</label>
                        <select name="perPage" id="perPage" class="form-control form-control-sm">
                            <option value="10" {{ request('perPage') == 10 ? 'selected' : '' }}>10</option>
                            <option value="25" {{ request('perPage') == 25 ? 'selected' : '' }}>25</option>
                            <option value="50" {{ request('perPage') == 50 ? 'selected' : '' }}>50</option>
                            <option value="100" {{ request('perPage') == 100 ? 'selected' : '' }}>100</option>
                        </select>
                    </form>

                    <!-- Número de registros selecionados -->
                    
                </div>
            <div class="mr-4">
                <small id="selected-count" class="text-muted">0 registros selecionados</small>
            </div>
        </div>
    </div>
   
    <script>
        document.getElementById('perPage').addEventListener('change', function () {
            document.getElementById('perPageForm').submit();
        });

    </script>

    @endsection
    @section('thead')
    <th>
        <input type="checkbox" class="form-control" id="select-all"></th>
    <th>
        <a href="{{ request()->fullUrlWithQuery([
            'sort' => 'name',
            'direction' => request('direction') === 'asc' && request('sort') === 'name' ? 'desc' : 'asc'
        ]) }}">
            {{ __('Name') }}
            @if(request('sort') === 'name')
                {!! request('direction') === 'asc' ? '&#9650;' : '&#9660;' !!}
            @endif
        </a>
    </th>
    <th>Follow Up</th>
    <th>Score</th>
    <th>ORIGEM</th>
    <th>Qualificação</th>
    <th>COMPORTAMENTO</th>
    <th>STATUS</th>
    <th>
        <a href="{{ request()->fullUrlWithQuery([
                'sort' => 'updated_at',
                'direction' => request('direction') === 'asc' && request('sort') === 'updated_at' ? 'desc' : 'asc'
            ]) }}">
                Última Interação
                @if(request('sort') === 'updated_at')
                    {!! request('direction') === 'asc' ? '&#9650;' : '&#9660;' !!}
                @endif
            </a>
    </th>
    <th>{{ __('crud.actions') }}</th>
    @endsection

    @section('tbody')
    @foreach ($setup['items'] as $item)
    <tr>
        <td><input type="checkbox" class="select-item form-control" value="{{ $item->id }}"></td>
        {{-- Nome e telefone --}}
        <td>
            <b>{{ $item->name }}</b>
            <p class="text-sm">{{ telefone($item->phone) }}</p>
        </td>
        {{-- Follow Up ligado/ desligado --}}
        <td>
            @if ($item->active_followup == 1)
                <span class="badge bg-success text-dark"> Ligado</span>
            @else
                <span class="badge bg-danger text-dark"> Desligado</span>
            @endif
        </td>
        {{-- Score --}}
        <td>
            @if($item->score_mosaic >= 80 && $item->score_mosaic <= 100) <span class="badge bg-success text-dark">SCORE
                ALTO</span>
                @elseif($item->score_mosaic >= 50 && $item->score_mosaic < 80) <span
                    class="badge bg-warning text-white">
                    SCORE MÉDIO</span>
                    @else
                    <span class="badge bg-danger text-white">SCORE BAIXO</span>
                    @endif

        </td>
        {{-- Origem --}}
        <td style="max-width: 20ch; overflow: hidden; text-overflow: ellipsis; cursor: pointer" onclick="openInfoModal({{ $item->id }})">
            @foreach ($item->tags as $contactTag)
                @if ($contactTag->type == 0)
            <span class="badge bg-{{ $contactTag->color }}">{{ $contactTag->name }}</span>
            @endif
            @endforeach
        </td>
        {{-- Qualificação --}}
        <td style="max-width: 20ch; overflow: hidden; text-overflow: ellipsis; cursor: pointer" onclick="openInfoModal({{ $item->id }})">
            @foreach ($item->tags as $contactTag)
            @if ($contactTag->type == 6)
            <span class="badge bg-{{ $contactTag->color }} text-white">{{ $contactTag->name }}</span>
            @endif
            @endforeach
        </td>
        {{-- Comportamento --}}
        <td style="max-width: 20ch; overflow: hidden; text-overflow: ellipsis; cursor: pointer" onclick="openInfoModal({{ $item->id }})">
            @foreach ($item->tags as $contactTag)
            @if ($contactTag->type == 1 || $contactTag->type == 2)
            <span class="badge bg-{{ $contactTag->color }} text-dark">{{ $contactTag->name }}</span>
            @endif
            @endforeach
        </td>
        {{-- Status do Kanban --}}
        <td>
            @php
                $color = $item->KanbanTasks()->first()->list->color ?? '';
                $title = $item->KanbanTasks()->first()->list->title ?? '';
            @endphp
            
            <span class="badge bg-{{ $color }} {{ $color == 'black' || $color == 'dark' ? 'text-white' : 'text-dark' }}">
                {{ $title }}
            </span>

        </td>
        <td>
            {{ $item->updated_at?->format('d/m/Y H:i') }}
        </td>
        <td>
            @php
            $comportamentos = $item->tags()
            ->withTrashed()
            ->whereIn('type', [1, 2])
            ->get()
            ->map(function ($tag) {
            return [
            'name' => $tag->name,
            'created_at' => $tag->pivot->created_at?->format('d/m/Y H:i'),
            'deleted' => $tag->trashed(),
            ];
            });
            @endphp

            <!-- CHAT -->
            {{-- <a href="{{ route('campaigns.create',['contact_id'=>$item->id]) }}" class="btn btn-outline-success
            btn-sm">
            <span class="btn-inner--icon"><i class="ni ni-chat-round"></i></span>
            <span class="btn-inner--text">{{ __('Start chat')}}</span>
            </a> --}}
            <!-- BOTÃO: Abrir modal com ID do contato -->
            <!-- BOTÃO: Abre o modal e passa o ID -->
            <button type="button" class="btn btn-info btn-sm open-info-modal" id="open-info-modal-{{ $item->id }}" data-id="{{ $item->id }}"
                data-score="{{ $item->score_mosaic }}"
                data-origem="{{ $item->tags->where('type', 0)->first()->name ?? '' }}"
                data-comportamento='@json($comportamentos)'
                data-qualifiction="{{ $item->tags->where('type', 6)->first()->name ?? '' }}"
                data-kanban="{{ $item->kanban_task ?? '' }}" data-name="{{ $item->name }}"
                data-phone="{{ telefone($item->phone) }}" data-score="{{ $item->score_mosaic }}"
                data-created="{{ $item->created_at->format('d/m/Y H:i') }}"
                data-updated="{{ $item->updated_at->format('d/m/Y H:i') }}"
                data-status="{{ $item->KanbanTasks()->first()->list->title ?? '' }}"
                data-colorStatus="{{ $item->KanbanTasks()->first()->list->color ?? 'info' }}" data-toggle="modal"
                data-target="#infoGroupModal">
                <i class="ni ni-circle-08"></i>
            </button>


            <!-- EDIT -->
            <a href="{{ route('contacts.edit',['contact'=>$item->id]) }}" class="btn btn-primary btn-sm">
                <i class="ni ni-ruler-pencil"></i>
            </a>

            <!-- DELETE -->
            @if (Auth::user()->isImpersonating())
            <button class="btn btn-danger btn-sm btn-delete-contact"
                data-url="{{ route('contacts.delete', ['contact' => $item->id]) }}">
                <i class="ni ni-fat-remove"></i>
            </button>
            @endif
        </td>
    </tr>
    @endforeach
    @endsection
    
    <!-- MODAL: Informação do Contato -->
    @include('contacts.modal')

    @section('js')
    @include('contacts::contacts.scripts')
    @endsection
    <div>
        
    </div>