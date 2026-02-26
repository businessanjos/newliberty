<div>
    <div class="row">
        @if (session()->has('success'))
            <div class="alert alert-success mt-3 alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if (session()->has('error'))
            <div class="alert alert-danger mt-3 alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="col-md-12 d-flex justify-content-between">
            <h1>Contatos</h1>
        </div>
        
        <div class="col-md-6 d-flex justify-content-between mt-3 mb-3">
            <input class="form-control" wire:model.live="search" type="search"
                placeholder="Pesquisar pelo nome ou telefone">
        </div>
        
        @if ($limitContact['can_create'])
            <div class="col-md-6 d-flex justify-content-end mt-3 mb-3">
                <button
                data-toggle="modal"
                data-target="#modalPimba"
                class="btn btn-icon btn-primary btn-wave"
                title="Cadastrar Kanban">
                    + Novo Contato
                </button>
            </div>
        @endif
    </div>

    @if(count($selectedContacts) > 0)
    <div class="card bg-ryko mb-3 border-warning" style="border-style: dashed;">
        <div class="card-body d-flex align-items-center flex-wrap justify-content-between py-2">
            <div class="d-flex align-items-center mb-2 mb-md-0">
                
                <span class="fw-bold me-3 text-warning">
                    <i class="bi bi-check-all"></i> {{ count($selectedContacts) }} selecionado(s)
                </span>
                
                <div wire:loading wire:target="assignUserToSelected" class="text-warning ms-2">
                    <i class="fas fa-spinner fa-spin"></i> Processando...
                </div>
            </div>

            <div class="d-flex align-items-center flex-wrap">
                <span class="me-2 text-muted small">Atribuir para:</span>
                
                <div class="btn-group" role="group" aria-label="Seleção de Usuário">
                    @foreach ($users as $user)
                        <input type="radio" 
                               class="btn-check assignment-radio" 
                               name="assigned_user" 
                               id="user_{{ $user->id }}" 
                               value="{{ $user->id }}" 
                               onclick="confirmAssignment({{ $user->id }}, '{{ $user->name }}')"
                               autocomplete="off">
                        <label class="btn btn-outline-primary btn-sm" for="user_{{ $user->id }}">
                            {{ $user->name }}
                        </label>
                    @endforeach
            
                    <input type="radio" 
                           class="btn-check assignment-radio" 
                           name="assigned_user" 
                           id="user_ai" 
                           value="" 
                           onclick="confirmAssignment('', 'IA (Automático)')"
                           autocomplete="off">
                    <label class="btn btn-outline-secondary btn-sm" for="user_ai">
                        Atribuir para IA
                    </label>
                </div>
            </div>
        </div>
    </div>
    @endif

    <div class="table-responsive">
        <table class="table align-items-center">
            <thead>
                <tr>
                    <th scope="col" style="width: 50px;">
                        <input type="checkbox" wire:model.live="selectAll" class="form-control" style="cursor: pointer;">
                    </th>
                    <th scope="col">Contato</th>
                    <th scope="col">Telefone</th>
                    <th scope="col">Origem</th>
                    <th scope="col">Pipeline/ Etapa</th>
                    <th scope="col">Última interação</th>
                    <th scope="col">Valor</th>
                    <th scope="col">Responsável</th>
                    <th class="text-center" scope="col">Ações</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($contacts as $index => $contact)
                    <tr wire:key="row-{{ $contact->id }}">
                        <td>
                            <input type="checkbox" 
                                wire:model.live="selectedContacts" 
                                value="{{ $contact->id }}"
                                class="form-control contact-checkbox"
                                style="cursor: pointer;">
                        </td>
                        <td class="d-flex align-items-center">
                            <span class="rounded-circle d-inline-flex align-items-center justify-content-center me-2"
                                style="width: 40px; height: 40px; font-weight: 600; color: #b59c6f; font-size: 16px; background-color: #ECE8E0;">
                                {{ Str::upper(Str::substr($contact->name, 0, 1)) }}{{ Str::upper(Str::substr(Str::after($contact->name, ' '), 0, 1)) }}
                            </span>
                            <div>
                                <div class="fw-semibold">
                                    {{ $contact->name }}
                                    @if ($contact->is_instagram)
                                        <i class="bi bi-instagram ms-1" style="color: #fa63ff;"></i>
                                    @endif
                                    @if ($contact->is_oficial == 1)
                                        <i class="bi bi-whatsapp ms-1 text-success"></i>
                                    @endif
                                    @if (!$contact->is_oficial && !$contact->is_instagram)
                                        <i class="bi bi-whatsapp ms-1 text-danger"></i>
                                    @endif
                                </div>
                                <small class="text-muted">ID: {{ $contact->id }}</small>
                            </div>
                        </td>
                        <td>
                            @if ($contact->is_instagram)
                                -
                            @else
                                <i class="bi bi-telephone me-2"></i>
                                {{ telefone($contact->phone, $contact->country->phone_code ?? '55') }}
                            @endif
                        </td>
                        <td>
                            <span class="badge badge-subtle bg-{{ $contact->tags->where('type', 0)->first()->color ?? '' }}">
                                {{ $contact->tags->where('type', 0)->first()->name ?? '-' }}
                            </span>
                        </td>
                        <td>
                            <span class="border rounded-pill px-2 badge badge-subtle bg-{{ $contact->KanbanTasks()->first()->list->color ?? '' }}">
                                {{ $contact->KanbanTasks()->first()->list->title ?? '-' }}
                            </span>
                        </td>
                        <td>{{ $contact->updated_at?->format('d/m/Y H:i') }}</td>
                        <td>
                            <strong>
                                R$ {{ number_format($contact->complements->potential_value ?? 0, 2, ',', '.') }}
                            </strong>
                        </td>
                        <td>
                            {{ $contact->user?->name ?? $contact->transferredTo?->name ?? 'IA' }}
                        </td>
                        <td class="text-center">
                            <div class="hstack gap-2 justify-content-center">
                                <button type="button" class="btn btn-sm btn-outline-ryko"
                                    wire:click="$dispatch('openTimelineModal', { id: {{ $contact->id }} })"
                                    data-bs-toggle="tooltip" title="Ver Informações">
                                    <i class="fa-solid fa-eye"></i>
                                </button>
                                <a href="{{ route('chat.index', ['contact_id' => $contact->id]) }}"
                                    class="btn btn-sm btn-outline-ryko btn-wave" data-bs-toggle="tooltip" title="Chat">
                                    <i class="fa-solid fa-comment-dots"></i>
                                </a>
                                <button data-toggle="modal"
                                    wire:click="$dispatch('openEditContactModal', { id: {{ $contact->id }} })"
                                    data-id="{{ $contact->id }}" data-target="#modalEditPimba"
                                    class="btn btn-sm btn-outline-ryko btn-wave" data-bs-toggle="tooltip" title="Editar Contato">
                                    <i class="fa-solid fa-pen"></i>
                                </button>
                                <button type="button" 
                                    wire:click="$dispatch('confirm-delete', { id: {{ $contact->id }} })"
                                    class="btn btn-sm btn-outline-danger">
                                    <i class="fa-solid fa-trash" title="Excluir"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted">
                            Nenhum registro encontrado
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <livewire:contacts.timeline />
    <livewire:contacts.create />
    <livewire:contacts.edit />

    <div class="mt-3">
        <div class="d-flex flex-wrap align-items-center justify-content-start mb-3">
            <div class="form-inline">
                <label for="perPage" class="mr-2">Exibir por página:</label>
                <select
                    wire:model.live="perPage"
                    name="perPage"
                    id="perPage"
                    class="form-control form-control-sm">
                    <option value="10">10</option>
                    <option value="25">25</option>
                    <option value="50">50</option>
                    <option value="100">100</option>
                </select>
            </div>
        </div>
        {{ $contacts->links(data: ['scrollTo' => false]) }}
    </div>
</div>

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
    function confirmAssignment(userId, userName) {
        setTimeout(() => {
            Swal.fire({
                title: 'Atribuir contatos?',
                text: `Deseja atribuir os contatos selecionados para: ${userName}?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Sim, atribuir!',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    @this.call('assignUserToSelected', userId);
                } else {
                    document.querySelectorAll('.assignment-radio').forEach(el => el.checked = false);
                }
            });
        }, 50);
    }

    document.addEventListener('livewire:init', () => {
        
        Livewire.on('confirm-delete', (event) => {
            const contactId = event.id || event[0].id; 
            Swal.fire({
                title: 'Você tem certeza?',
                text: "Você realmente deseja remover esse contato?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Sim',
                cancelButtonText: 'Não'
            }).then((result) => {
                if (result.isConfirmed) {
                    @this.deleteContact(contactId);
                }
            });
        });

        
    });
    </script>
@endpush