<div>
    @section('admin_title')
        Configurar Notificações por Template
    @endsection

    <div class="row">
        <div class="col-md-8 d-flex justify-content-end mt-3 mb-3">
            <input
                class="form-control mx-3"
                wire:model.live="search"
                type="search"
                placeholder="Pesquisar pelo template"
            >
        </div>

        <div class="col-md-4 d-flex justify-content-end mt-3 mb-3">
            <a href="{{ route('notifications-templates.create') }}" 
               class="btn btn-icon btn-primary btn-wave" 
               data-bs-toggle="tooltip"
               title="Configurar Notificação">
                <i class="fa-solid fa-gears fa-xl"></i>
            </a>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table align-items-center table-flush">
            <thead>
                <tr>
                    <th scope="col">Template</th>
                    <th scope="col">Tempo (minutos)</th>
                    <th class="text-center" scope="col">Ações</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($notificationTemplates as $index => $notificationTemplate)
                    <tr
                        wire:key="notification-template-{{ $notificationTemplate->id }}-{{ $page ?? 1 }}-{{ $index }}"
                        x-data="{
                            deleteItem(id) {
                                Swal.fire({
                                    title: 'Você tem certeza?',
                                    text: 'Você realmente deseja remover esse registro?',
                                    icon: 'warning',
                                    showCancelButton: true,
                                    confirmButtonColor: '#3085d6',
                                    cancelButtonColor: '#d33',
                                    confirmButtonText: 'Sim',
                                    cancelButtonText: 'Não'
                                }).then((result) => {
                                    if (result.isConfirmed) {
                                        $wire.set('itemId', id);
                                        $wire.call('delete');
                                    }
                                });
                            }
                        }"
                    >
                        <td>{{ $notificationTemplate->templateMeta->description }}</td>
                        <td>
                            @php
                                $days = floor($notificationTemplate->time / 1440);
                                $hours = floor(($notificationTemplate->time % 1440) / 60);
                                $minutes = $notificationTemplate->time % 60;
                            @endphp
                            {{ $days > 0 ? $days . ' dia(s), ' : '' }}
                            {{ $hours > 0 ? $hours . ' hora(s), ' : '' }}
                            {{ $minutes > 0 ? $minutes . ' minuto(s)' : '' }}
                        </td>
                        <td class="text-center">
                            <div class="hstack gap-2 justify-content-center">
                                <a
                                    href="{{ route('notifications-templates.edit', $notificationTemplate->id) }}"
                                    class="btn btn-sm btn-outline-light"
                                    title="Editar"
                                    data-bs-toggle="tooltip"
                                >
                                    <i class="fa-solid fa-pen"></i>
                                </a>

                                <button
                                    x-on:click="deleteItem('{{ $notificationTemplate->id }}')"
                                    class="btn btn-sm btn-outline-danger"
                                    title="Excluir"
                                    data-bs-toggle="tooltip"
                                >
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center text-muted">
                            Nenhum registro encontrado
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Paginação --}}
    <div class="mt-3">
        {{ $notificationTemplates->links(data:['scrollTo' => false]) }}
    </div>
</div>
