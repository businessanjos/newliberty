<div class="row" x-data="{ typeStart: '0' }">
    <div class="col-xl-12 order-xl-1">
        <div class="card shadow sm p-3">
            <div class="card-header border-0">
                <div class="row align-items-center">
                    <div class="col-8">
                        <h2 class="mb-0">Configurar campanha</h2>
                        <h4 style="color: red"> ATENÇÃO!! Templates oficiais = As mensagens enviadas terão um custo definido pela Meta de acordo com a categoria do seu template.</h4>
                        <h4> Se o seu número é novo, não recomendamos mandar campanhas para mais de 100 contatos!</h4>
                    </div>
                    <div class="col-4 justify-content-end d-flex">
                        <a class="btn btn-primary" href="{{ route('campaigns.index') }}">
                            Voltar
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body shadow sm p-3">
              <div class="row g-3" x-data="{ canal: @entangle('canal').defer, typeStart: @entangle('typeCampaign') }">

                    <!-- Nome da campanha -->
                    <div class="col-md-3">
                        <label class="form-label required">Nome da Campanha</label>
                        <input
                            type="text"
                            wire:model="description"
                            class="form-control @error('description') is-invalid @enderror"
                        >
                    </div>

                    <!-- Canal -->
                    <div class="col-md-3">
                        <label class="form-label required">Canal</label>
                        <select
                            class="form-control"
                            x-model="canal"
                            wire:model="canal"
                            @change="$wire.set('templateId', '')"
                        >   
                            <option value="">Selecionar</option>
                            <option value="oficial">Oficial</option>
                            <option value="web">Web</option>
                        </select>
                    </div>

                    <!-- Template Oficial -->
                    <div class="col-md-3" x-show="canal === 'oficial'" x-transition>
                        <label class="form-label required">Template (Oficial)</label>
                        <select
                            wire:model="templateId"
                            class="form-control @error('templateId') is-invalid @enderror"
                        >
                            <option value="">Selecionar</option>
                            @foreach ($templates as $template)
                                <option value="{{ $template->id }}">
                                    {{ $template->id }} - {{ $template->description ?? 'template' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Template Web -->
                    <div class="col-md-3" x-show="canal === 'web'" x-transition>
                        <label class="form-label required">Template (Web)</label>
                        <select
                            wire:model="templateId"
                            class="form-control @error('templateId') is-invalid @enderror"
                        >
                            <option value="">Selecionar</option>
                            @foreach ($templatesEvo as $template)
                                <option value="{{ $template->id }}">
                                    {{ $template->id }} - {{ $template->description ?? 'template' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Execução -->
                    <div class="col-md-3">
                        <label class="form-label">Execução da Campanha</label>
                        <select
                            class="form-control"
                            wire:model="typeCampaign"
                            x-model="typeStart"
                        >
                            <option value="0">Agora</option>
                            <option value="1">Agendar</option>
                        </select>
                    </div>

                    <!-- Data -->
                    <div class="col-md-3" x-show="typeStart == 1" x-cloak>
                        <label class="form-label">Data de Execução</label>
                        <input
                            type="datetime-local"
                            wire:model="startDate"
                            class="form-control"
                        >
                    </div>

                </div>

                <div class="row col-12 mt-4">
                    <div class="col-6">
                        @if(sizeof($selectedContacts) == 0)
                           <span class="mr-2 fs-5" style="font"> Selecionar Contatos </span>
                        @endif

                        @if(sizeof($selectedContacts) > 0)
                           <span class="mr-2 fs-5"> Alterar Contatos </span>
                        @endif

                        <button type="button" data-toggle="modal" data-target="#modalMsg"
                            class="btn btn-primary btn-sm" style="font-size: 1rem" title="Enviar mensagem teste"
                            >
                            <i class="bi bi-person-add"></i>
                        </button>

                        @if(sizeof($selectedContacts) > 0)
                            <span class="fs-5"> {{ sizeof($selectedContacts) }} contatos selecionados</span>
                        @endif

                        @error('selectedContacts')
                            <div class="invalid-feedback" style="display: block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row col-12 justify-content-center">
                    <div class="col-3 d-flex justify-content-center">
                        <button class="btn btn-primary w-100 fs-5 text-center" wire:click="save" wire:target="save" wire:loading.disabled>
                            <span x-show="typeStart == '0'" wire:target="save" wire:loading.remove>
                                Iniciar
                            </span>

                            <span x-show="typeStart == '1'" wire:target="save" wire:loading.remove x-cloak>
                                Agendar
                            </span>

                            <span wire:loading wire:target="save">
                                <x-loading.spinner style="width:30px; display: block !important;"/>
                            </span>
                        </button>
                    </div>
                </div>

                <div wire:ignore.self class="modal fade" id="modalMsg" tabindex="-1" role="dialog"
                    aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-dialog-centered" role="document" style="max-width: 1140px;">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h3 class="modal-title">Selecionar contatos
                                    <br>
                                    <small>Os contatos selecionados vão receber a mensagem de campanha </small>
                                </h3>
                                <button type="button btn-primary" class="close" data-dismiss="modal"
                                    aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="row col-12">
                                    <div class="col-3">
                                        <label style="cursor: pointer" for="baseContacts">Base de contatos</label>
                                        <select class="form-control" id="baseContacts" wire:model.live='baseContacts' wire:change="changeSelected">
                                            <option value="1"> Whatsapp Oficial </option>
                                            <option value="0"> Whatsapp Web </option>
                                        </select>
                                    </div>
                                    <div class="col-3 d-flex align-items-end">
                                        <a href="{{route('imports.index')}}">
                                            <button class="btn btn-primary"> Importar mais contatos </button>
                                        </a>
                                    </div>
                                </div>

                                <div class="row col-12 mt-3">
                                    <div class="col-3">
                                        <label style="cursor: pointer" for="kanbanId">Kanban</label>
                                        <select class="form-control" id="kanbanId" wire:model.live='kanbanId' wire:change="changeSelected">
                                            <option value="" selected >Todas </option>
                                            @foreach ($kanbans as $kanban)
                                                <option value="{{ $kanban->value }}">{{ $kanban->label() }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-3">
                                        <label style="cursor: pointer" for="tagId">Tags</label>
                                        <select class="form-control" id="tagId" wire:model.live='tagId' wire:change="changeSelected">
                                            <option value="" selected >Todas</option>
                                            @foreach ($tags as $tag)
                                                <option value="{{ $tag->id }}">{{ $tag->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-6 row m-0 mt-2 justify-content-end">
                                        <div class="col-3 p-0">
                                            <label style="cursor: pointer">Visualizar</label>
                                            <select class="form-control"
                                                wire:model.live='nElements'>
                                                <option value="10">10</option>
                                                <option value="25">25</option>
                                                <option value="50">50</option>
                                                <option value="50">100</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="row col-12 mt-3">
                                    <input class="form-control w-75 mx-3 mb-3" wire:model.live="search" type="search" placeholder="Buscar por Nome ou Telefone">

                                    <div class="table-responsive" style="max-height: 50vh; overflow:scroll">
                                        <table class="table align-items-center table-flush">
                                            <thead>
                                                <tr>
                                                    <th>
                                                        <input class="form-control" type="checkbox" id="allCheckboxes"
                                                            wire:model.live="allContactsInSelection"
                                                            wire:change="changeSelected" />
                                                    </th>
                                                    <th>
                                                        Nome
                                                    </th>
                                                    <th>
                                                        Número
                                                    </th>
                                                    <th>
                                                        Tags
                                                    </th>
                                                    <th>
                                                        Kanban
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @for ($i = 0; $i < $nElements; $i++)
                                                @if(isset($contacts[$i]))
                                                    <tr style="height: 6vh">
                                                        <td>
                                                            <input class="form-control" type="checkbox" id="{{ $contacts[$i]->id }}"
                                                                wire:model.live="selectedContacts" value="{{ $contacts[$i]->id }}">
                                                        </td>
                                                        <td
                                                            style="width: 20ch; overflow: hidden; text-overflow: ellipsis; cursor: pointer">
                                                            {{ $contacts[$i]->name }}
                                                        </td>
                                                        <td>
                                                            {{ telefone(explode('@', $contacts[$i]->phone)[0]) }}
                                                        </td>
                                                        <td
                                                            style="width: 20ch; overflow: hidden; text-overflow: ellipsis; cursor: pointer">
                                                            @forelse ($contacts[$i]->tags as $contactTag)
                                                                <span
                                                                    class="badge bg-{{ $contactTag->color }} text-dark">{{ $contactTag->name }}</span>
                                                            @empty
                                                                Sem Tags
                                                            @endforelse
                                                        </td>
                                                        <td
                                                            style="width: 20ch; overflow: hidden; text-overflow: ellipsis; cursor: pointer">
                                                            @if (isset($contacts[$i]->KanbanTasks) && sizeof($contacts[$i]->KanbanTasks) != 0)
                                                                <span
                                                                    class="badge bg-{{ $contacts[$i]->KanbanTasks[0]->list->color }} text-dark">
                                                                    {{ $contacts[$i]->KanbanTasks[0]->list->title }}
                                                                </span>
                                                            @else
                                                                Sem informações
                                                            @endif
                                                        </td>
                                                    </tr>
                                                @else
                                                    @if ($i < 10)
                                                        <tr style="height: 6vh">
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                        </tr>
                                                    @endif
                                                @endif
                                                @endfor
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="row col-12 p-0 justify-content-end">
                                        {{ $contacts->links('livewire.pagination.pagination-without-label', data: ['scrollTo' => false]) }}
                                    </div>
                                    <div class="row col-12 justify-content-center">
                                        <button class="btn btn-primary" data-dismiss="modal">Salvar</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
