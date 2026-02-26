<div>

    @section('admin_title')
    @endsection

    @if (session()->has('message'))
        <div class="alert alert-success" x-data="{ show: true }" x-init="setTimeout(() => show = false, 3000)" x-show="show">
            {{ session('message') }}
        </div>
    @endif

    <div class="container-fluid mt-4" wire:poll.15s>
        <div class="row mb-3">
            <div class="col-md-8">
                <h1 class="page-title fw-semibold fs-18 mb-0">Mensagem Follow Up</h1>
            </div>
            <div class="col-md-4 d-flex justify-content-end">
                <input class="form-control w-75 mx-3" wire:model.live="search" type="search" placeholder="Buscar...">
                <a href="{{ route('upload-media.create') }}" class="btn btn-icon btn-primary btn-wave" data-bs-toggle="tooltip"
                data-bs-placement="top" title="Cadastrar mídia">
                    <i class='ni ni-fat-add'></i>
                </a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table text-nowrap table-bordered">
                <thead>
                    <tr>
                        <th scope="col">Descrição</th>
                        <th scope="col">Tipo</th>
                        <th class="w-100px" scope="col">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($medias as $media)
                    
                        <tr wire:key="media_{{ $media->id }}">
                            <td>
                                @if (!is_null($media->image_name))
                                    {{ \Illuminate\Support\Str::limit($media->image_name, 100) }}
                                @endif
                                @if (!is_null($media->description))
                                    {{ \Illuminate\Support\Str::limit($media->description, 100) }}
                                @endif
                                @if ($media->header_audio != null)
                                    {{ $media->header_audio }}
                                @endif
                            </td>
                            <td>{{ $media->type == 1 ? 'Conversacional' : 'Follow up' }}</td>
                            <td>
                                <div class="hstack gap-2 flex-wrap">
                                    <input type="hidden" id="token" value="{{ csrf_token() }}">
                                    
                                    <a href="{{ route('upload-media.edit', $media->id) }}"
                                    class="btn btn-sm btn-outline-light " title="Editar Mídia"
                                    data-bs-toggle="tooltip">
                                     <i class="fa-solid fa-pencil"></i>
                                    </a>

                                    <button data-id="{{ $media->id }}" wire:click="delete"
                                            class="btn btn-sm btn-outline-danger btn-delete-item"
                                            title="Excluir Mídia" data-bs-toggle="tooltip">
                                        <i class="fa fa-solid fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr class="text-center">
                            <td colspan="3">Nenhum registro encontrado.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {!! $medias->links(data:['scrollTo' => false]) !!}
        </div>
    </div>
</div>


@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('livewire:init', function () {
            $(document).on('click', '.btn-delete-item', function (e) {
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
    </script>
@endpush
