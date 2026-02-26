<div wire:poll.15s>
    
    <div class="row">
        <div class="col-md-3 d-flex flex-column justify-content-end mt-3 mb-3">
            <input class="form-control mx-3" wire:model.live="search" type="search"
                placeholder="Pesquisar pelo nome da empresa, email ou ID">
        </div>

        <div class="col-md-2 d-flex flex-column justify-content-end mt-3 mb-3">
            <label for="status" class="mb-1">Assistente IA</label>
            <select wire:model.live="statusIa" class="form-control form-control-alternative select2init">
                <option value="" >Todos</option>
                <option value="1">Ligado</option>
                <option value="0">Desligado</option>
            </select>
        </div>

        <div class="col-md-2 d-flex flex-column justify-content-end mt-3 mb-3">
            <label for="status" class="mb-1">Whatsapp</label>
            <select wire:model.live="statusWpp" class="form-control form-control-alternative select2init">
                <option value="" >Todos</option>
                <option value="yes">Ligado</option>
                <option value="no">Desligado</option>
            </select>
        </div>

        <div class="col-md-2 d-flex flex-column justify-content-end mt-3 mb-3">
            <label class="mb-1">Assinatura</label>
            <select wire:model.live="subscription" class="form-control form-control-alternative select2init">
                <option value="" >Todos</option>
                <option value="Ativa">Ativa</option>
                <option value="Cancelado">Cancelado</option>
                <option value="Expirada">Expirada</option>
                <option value="Não iniciado">Não iniciado</option>
            </select>
        </div>


        <div class="col-md-2 d-flex flex-column justify-content-end mt-3 mb-3">
            <label for="startDate" class="mb-1">Data criação</label>
            <input type="date" wire:model.live="startDate" 
                class="form-control form-control-alternative select2init form-control-sm w-auto">
        </div>
    
    </div>
    <div class="table-responsive">
        <table class="table align-items-center table-flush">
            <thead >
                <tr>
                    <th>ID</th>
                    <th scope="col">{{ __('Name') }}</th>
                    @if (config('settings.show_company_logo'))
                    <th scope="col">{{ __('Logo') }}</th>
                    @endif

                    <th scope="col">{{ __('Owner email') }}</th>
                    <th scope="col">Telefone</th>
                    <th scope="col">Doutor(a)</th>
                    <th scope="col">Assistente IA</th>
                    <th scope="col">Whatsapp</th>
                    <th scope="col">Assinatura</th>
                    <th scope="col">Data de criação</th>
                    <th scope="col">Contatos</th>
                    <th scope="col">Agendamentos</th>
                    <th scope="col"></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($companies as $company)
                <tr>
                    <td>{{ $company->id }}</td>
                    @if(auth()->user()->hasRole('manager'))
                    <td><a href="{{ route('admin.companies.loginas', $company) }}">{{ $company->name }}</a></td>
                    @else
                    <td><a href="{{ route('admin.companies.edit', $company) }}">{{ $company->name }}</a></td>
                    @endif

                    @if (config('settings.show_company_logo'))
                    <td><img class="rounded" src={{ $company->icon }} width="50px" height="50px"></img></td>
                    @endif

                    <td>
                        <a
                            href="mailto: {{ $company->user?$company->user->email:""  }}">{{  $company->user?$company->user->email:__('Deleted')  }}</a>
                    </td>
                    <td>
                        {{ $company->user ? $company->user->phone : "" }}
                    </td>
                    <td>
                        {{ $company->ai_config['doctor'] ?? '' }}
                    </td>
                    
                    <td>
                        @if($company->status_ia == 1)
                        <span class="badge badge-subtle bg-success">Ligado</span>
                        @else
                        <span class="badge badge-subtle bg-danger">Desligado</span>
                        @endif
                    </td>
                    <td>
                        {{ $company->config }}
                        @if($company->getConfig('whatsapp_settings_done') == 'yes' || $company->getConfig('evolution_whatsapp_settings_done') == 'yes')
                            <span class="badge badge-subtle bg-success">{{ __('Active') }}</span>
                        @else
                        
                        <span class="badge badge-subtle bg-danger">{{ __('Not active') }}</span>

                        @endif
                    </td>

                    <td>
                        @if($company->status_subscription == 'Ativa')
                        <span class="badge badge-subtle bg-success">{{ $company->status_subscription }}</span>
                        @endif

                        @if($company->status_subscription == 'Cancelado')
                        <span class="badge badge-subtle bg-danger">{{ $company->status_subscription }}</span>
                        @endif

                        @if($company->status_subscription == 'Expirada')
                        <span class="badge badge-subtle bg-warning">{{ $company->status_subscription }}</span>
                        @endif

                        @if($company->status_subscription == 'Não iniciado')
                        <span class="badge badge-subtle bg-dark">{{ $company->status_subscription }}</span>
                        @endif

                    </td>

                    <td>{{ $company->created_at ? $company->created_at->format('d/m/Y H:i') : ''  }}</td>
                    <td>
                        {{ $company->conversations }}
                    </td>
                    <td>{{ $company->pos_conversations }} (
                        {{ ($company->conversations + $company->pos_conversations) > 0 ? round(($company->pos_conversations / ($company->conversations + $company->pos_conversations)) * 100, 2) : 0 }}%
                        )
                    </td>
                    @if (auth()->user()->hasRole('support'))
                    <td>
                        <a class="dropdown-item"
                            href="{{ route('admin.companies.show', $company) }}">
                            <svg xmlns="http://www.w3.org/2000/svg" title="{{ __('Show') }}" height="20" width="20" viewBox="0 0 576 512"><!--!Font Awesome Free 6.7.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.--><path d="M288 32c-80.8 0-145.5 36.8-192.6 80.6C48.6 156 17.3 208 2.5 243.7c-3.3 7.9-3.3 16.7 0 24.6C17.3 304 48.6 356 95.4 399.4C142.5 443.2 207.2 480 288 480s145.5-36.8 192.6-80.6c46.8-43.5 78.1-95.4 93-131.1c3.3-7.9 3.3-16.7 0-24.6c-14.9-35.7-46.2-87.7-93-131.1C433.5 68.8 368.8 32 288 32zM144 256a144 144 0 1 1 288 0 144 144 0 1 1 -288 0zm144-64c0 35.3-28.7 64-64 64c-7.1 0-13.9-1.2-20.3-3.3c-5.5-1.8-11.9 1.6-11.7 7.4c.3 6.9 1.3 13.8 3.2 20.7c13.7 51.2 66.4 81.6 117.6 67.9s81.6-66.4 67.9-117.6c-11.1-41.5-47.8-69.4-88.6-71.1c-5.8-.2-9.2 6.1-7.4 11.7c2.1 6.4 3.3 13.2 3.3 20.3z"/></svg>
                        </a>
                    </td>
                    @endif

                    @if (!auth()->user()->hasRole('support'))
                    <td class="text-right">
                        <div class="dropdown">
                            <a class="btn btn-sm btn-icon-only" href="#" role="button" data-toggle="dropdown"
                                aria-haspopup="true" aria-expanded="false">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 6.75a.75.75 0 110-1.5.75.75 0 010 1.5zM12 12.75a.75.75 0 110-1.5.75.75 0 010 1.5zM12 18.75a.75.75 0 110-1.5.75.75 0 010 1.5z" />
                                </svg>
                            </a>

                            <div class="dropdown-menu dropdown-menu-right dropdown-menu-arrow">
                                <a class="dropdown-item"
                                    href="{{ route('admin.companies.edit', $company) }}">{{ __('Edit') }}</a>
                                <a class="dropdown-item"
                                    href="{{ route('admin.companies.loginas', $company) }}">{{ __('Login as') }}</a>

                                @if ($hasCloner)
                                <a class="dropdown-item"
                                    href="{{ route('admin.companies.create')."?cloneWith=".$company->id }}">{{ __('Clone it') }}</a>
                                @endif
                            </div>
                        </div>
                    </td>
                    @endif
                </tr>
                @endforeach
            </tbody>

        </table>
        <br /><br /><br />

    </div>
    <div class="card-footer py-4">
        <nav class="d-flex justify-content-end" aria-label="...">
            {{ $companies->links(data:['scrollTo' => false]) }}
        </nav>
    </div>
</div>
