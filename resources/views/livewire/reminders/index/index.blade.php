<div>
    <div class="row mb-3 align-items-end">
        <div class="col-md-2">
            <label class="mb-1">Pesquisar</label>
            <input class="form-control" wire:model.live="search" type="search" placeholder="Pesquisar pelo nome ">
        </div>

        <div class="col-md-2">
            <label for="status" class="mb-1">Canal</label>
            <select wire:model.live="channel" class="form-control form-control-alternative select2init">
                <option value="">Todos</option>
                <option value="web">Web</option>
                <option value="meta">Oficial</option>
            </select>
        </div>

        <div class="col-md-2">
            <label class="mb-1">Tipo do lembrete</label>
            <select wire:model.live="types" class="form-control form-control-alternative select2init">
                <option value="">Todos</option>
                <option value="3">Lembrete de consulta</option>
                <option value="4">Confirmação de presença</option>
            </select>
        </div>
        <div class="col-md-6 d-flex justify-content-end">
            <a href="{{ route('reminders.create') }}" class="btn btn-icon btn-primary btn-wave" data-bs-toggle="tooltip"
                data-bs-placement="top" title="Cadastrar lembrete" style="font-size: 1.5rem">
                <i class='ni ni-fat-add'></i>
            </a>
        </div>
    </div>
    <div class="table-responsive ">
        <div class="table-responsive">
            <table class="table align-items-center table-flush" style="text-align: center">
                <thead>
                    <tr>
                        <th scope="col"> Usuário Criação </th>
                        <th scope="col"> Nome Lembrete </th>
                        <th scope="col"> Canal </th>
                        <th scope="col"> Tipo do Template </th>
                        <th scope="col"> Horas Antes </th>
                        <th scope="col"> Dias Antes </th>
                        <th scope="col"> Ações </th>
                    </tr>
                </thead>
                <tbody>
                    @if (is_array($reminders) || is_object($reminders))
                        @forelse ($reminders as $reminder)
                            <tr wire:key="reminder-{{ $reminder->id }}">
                                <td style="max-width: 20ch; overflow: hidden; text-overflow: ellipsis;">
                                    {{ $reminder->user?->name }}
                                </td>
                                <td title="{{ $reminder->description ?? 'Sem nome' }}"
                                    style="max-width: 20ch; overflow: hidden; text-overflow: ellipsis;">
                                    {{ $reminder->description ?? 'Sem nome' }}
                                </td>
                                @if ($reminder->template_meta_id)
                                    <td>
                                        Oficial
                                    </td>
                                @else
                                    <td>Web</td>
                                @endif

                                @if ($reminder->templatesMeta && $reminder->templatesMeta->template_types_id == 3)
                                    <td>
                                        Lembrete
                                    </td>
                                @endif
                                @if ($reminder->templatesMeta && $reminder->templatesMeta->template_types_id == 4)
                                    <td>
                                        Confirmação
                                    </td>
                                @endif
                                @if ($reminder->templatesEvo && $reminder->templatesEvo->template_types_id == 3)
                                    <td>
                                        Lembrete
                                    </td>
                                @endif
                                @if ($reminder->templatesEvo && $reminder->templatesEvo->template_types_id == 4)
                                    <td>
                                        Confirmação
                                    </td>
                                @endif

                                <td style="max-width: 20ch; overflow: hidden; text-overflow: ellipsis;" type="time">
                                    {{ $reminder->hours_before }}
                                </td>
                                <td style="max-width: 20ch; overflow: hidden; text-overflow: ellipsis;">
                                    {{ $reminder->days_before }}
                                </td>

                                <td class="d-flex flex-row gap-2 justify-content-center">
                                    {{-- <form action="{{ route('reminders.destroy', $reminder->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE') --}}
                                    <button class="btn btn-outline-warning btn-sm btn-delete-reminder"
                                        title="Excluir Lembrete" data-id={{ $reminder->id }}>
                                        <i class="fa-solid fa-remove"></i>
                                    </button>
                                    {{-- </form> --}}
                                    <a type="button" class="btn btn-outline-light btn-sm" title="Editar"
                                        href="{{ route('reminders.edit', $reminder->id) }}">
                                        <i class="fa fa-pencil"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7">Você ainda não possui nenhum template cadastrado!</td>
                            </tr>
                        @endforelse
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('livewire:init', function() {
            $(document).on('click', '.btn-delete-reminder', function(e) {
                e.preventDefault();
                const $this = $(this);

                Swal.fire({
                    title: 'Você tem certeza?',
                    text: "Você realmente deseja remover esse lembrete ?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Sim',
                    cancelButtonText: 'Não'
                }).then((result) => {
                    if (result.isConfirmed) {
                        @this.set('reminderId', $this.data('id'));
                        @this.dispatch('deleteReminder');
                    }
                });
            });
        });
    </script>
@endpush

@script
    <script>
        $wire.on('sucessoooooo', () => {
            Swal.fire({
                title: 'Sucesso!',
                text: "Lembrete excluído com sucesso!",
                icon: 'success',
                confirmButtonColor: '#3085d6',
                confirmButtonText: 'Ok',
            })
        })
    </script>
@endscript
