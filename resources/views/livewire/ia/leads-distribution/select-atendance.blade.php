<div>
    
    <h6 class="fw-bold mb-3">Selecione o Atendente</h6>
    @error('selected_user_id') <div class="text-danger small mb-2">{{ $message }}</div> @enderror

    <div class="row g-2">
        @forelse ($users as $user)
        <div class="col-md-6">
            <label class="border rounded p-3 w-100 d-flex align-items-center cursor-pointer selectable-card">
                <input type="radio" style="border: 1px solid #ccc !important"
                    class="ml-1 custom-lead-distribution me-3" name="selected_user"
                    wire:model.live="selected_user_id" value="{{ $user->id }}">
                <div class="ml-4 d-flex align-items-center flex-grow-1">
                    <div class="rounded-circle bg-ryko text-secondary fw-bold d-flex align-items-center justify-content-center me-3"
                        style="width:40px; height:40px;">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                    <div>
                        <div class="fw-semibold">{{ $user->name }}</div>
                        <span
                            style="width: 10px; height: 10px; background-color: rgb(68, 191, 68); border-radius: 50%; display: inline-block; margin-right: 5px;">
                        </span> Online
                    </div>
                </div>
            </label>
        </div>
        @empty
        <p class="text-muted small">Nenhum usuário encontrado.</p>
        @endforelse
    </div>

    <div class="mt-4">
        <h2>Leads a serem distribuidos: {{ $total }}</h2>
        
        <div class="row">
            <div class="col-6">
                <label class="border rounded p-3 form-check d-flex align-items-center selectable-card cursor-pointer">
                    <input type="radio" style="border: 1px solid #ccc !important"
                        class="ml-1 form-check-input custom-lead-distribution me-3" name="visible_type" value="todistribute"
                        wire:model.live="visible_type">
                    <div class="flex-grow-1 ml-5">
                        <strong>Leads a serem distribuidos</strong>
                    </div>
                </label>
            </div>
            <div class="col-6">

                <label class="border rounded p-3 form-check d-flex align-items-center selectable-card cursor-pointer">
                    <input type="radio" style="border: 1px solid #ccc !important"
                        class="ml-1 form-check-input custom-lead-distribution me-3" name="visible_type" value="distributed"
                        wire:model.live="visible_type">
                    <div class="flex-grow-1 ml-5">
                        <strong>Leads distribuidos</strong>
                    </div>
                </label>
            </div>
        </div>
        <div class="row">
            <div class="col-6">
                <input type="text" class="form-control mb-2 mt-2" placeholder="Buscar por nome ou telefone" wire:model.live="search">

            </div>
            <div class="col-6">
                <select wire:model.live="tag_id"
                    class="mt-2 form-control form-control-alternative select2init">
                    <option value="">Selecione Etiquetas</option>
                    @foreach ($tags as $tag)
                        <option value="{{ $tag->id }}">{{ $tag->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="d-flex justify-content-between align-items-center mb-2">
            @if(!empty($contacts))
            <div>
                <a href="#" class=" text-decoration-none me-3" wire:click.prevent="selectAllContacts">
                    Selecionar todos</a>
                <a href="#" class="text-decoration-none text-danger"
                    wire:click.prevent="deselectAllContacts">Desmarcar todos</a>
            </div>
            @endif
        </div>
        @error('selected_contacts') <div class="text-danger small mb-2">{{ $message }}</div> @enderror

        @if(!empty($contacts) && $contacts->count() > 0)
        @if ($contacts->count() > 0)
            <div class="table-responsive">
                <table class="table align-middle bg-body-secondary bg-opacity-10" >
                    <thead >
                        <tr>
                            <th scope="col" style="width: 50px;"></th>
                            <th scope="col">Nome</th>
                            <th scope="col">Telefone</th>
                            @if ($visible_type == 'distributed')
                                <th scope="col">Distribuido para</th>
                            @endif
                            
                            <th scope="col">Etiquetas</th>
                            <th scope="col">Etapa Kanban</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($contacts as $contact)
                            <tr class="cursor-pointer">
                                <td>
                                    <input type="checkbox" class="form-check-input custom-lead-distribution"
                                        value="{{ $contact->id }}" wire:model="selected_contacts">
                                </td>
                                <td>{{ $contact->name }}</td>
                                <td>{{ Str::before($contact->phone, '@') }}</td>
                                @if ($visible_type == 'distributed')
                                    <td>{{ $contact->transferredTo->name ?? '' }}</td>
                                @endif
                                <td>
                                    @foreach ($contact->tags->whereIn('type', [0, 3, 5])->unique('name') as $contactTag)
                                        <span class="badge bg-{{ $contactTag->color }} me-1">
                                            {{ $contactTag->name }}
                                        </span>
                                    @endforeach
                                </td>
                                <td>{{ $contact->KanbanTasks()->first()->list->title ?? '' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="mt-3">
                    {{ $contacts->links(data: ['scrollTo' => false]) }}
                </div>
            </div>
        @else
            <div class="text-center py-5 border rounded">
                <i class="fa-solid fa-users fa-2x text-muted mb-2"></i>
                <p class="text-muted small mb-0">Todos os leads já estão distribuídos</p>
            </div>
        @endif

        @else
        <div class="text-center py-5 border rounded">
            <i class="fa-solid fa-users fa-2x text-muted mb-2"></i>
            <p class="text-muted small mb-0">Nenhum lead encontrado</p>
        </div>
        @endif

    </div>
    <div class="text-end mt-4">
        <button type="button" class="btn bg-ryko text-white fw-semibold"
                wire:click="distributeLeads" wire:loading.attr="disabled">
            <span wire:loading.remove wire:target="distributeLeads">
                <i class="fa-solid fa-user-plus me-1"></i> Distribuir Leads
            </span>
            <span wire:loading wire:target="distributeLeads">
                Distribuindo...
            </span>
        </button>
    </div>
</div>

@script
    <script>
        $wire.on('distributeLeadsSuccess', () => {
            Swal.fire({
                title: 'Sucesso!',
                text: "Leads distribuídos com sucesso!",
                icon: 'success',
                confirmButtonColor: '#3085d6',
                confirmButtonText: 'Ok',
            })
        })
    </script>
@endscript