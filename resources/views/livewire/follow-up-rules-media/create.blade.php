<div >
    <h1>Follow Up</h1>

    <div class="row">
        <div class="col-12">
            <p class="text-danger">Este Follow UP será descontinuado 31/10/2025, favor cadastrar as suas jornadas de follow up (Follow Journey).
                <a style="text-decoration: underline" href="{{ route('follow-up-rule.create') }}">Clique aqui</a>
            </p>
        </div>
        {{-- <div class="col-md-4">
            <div class="mb-4">
                <label for="name" class="form-label required">Selecione mensagem</label>
                <select class="form-control" wire:model="media_id">
                    <option value="">Selecione uma mensagem</option>
                    @foreach ($medias as $media)
                    <option value="{{ $media->id }}">
                        {{ \Illuminate\Support\Str::limit(is_null($media->description) ? $media->image_name : $media->description, 100) }}
                    </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="col-md-2">
            <div class="mb-4">
                <label for="quantity_days" class="form-label">Quantidade dias</label>
                <input type="number" id="quantity_days" class="form-control" wire:model="quantity_days">
            </div>
        </div>
        <div class="col-md-2">
            <div class="mb-4">
                <label for="time" class="form-label">Tempo (hrs)</label>
                <input type="time" class="form-control" wire:model="time">
            </div>
        </div>

        <div class="col-md-3">
            <div class="mb-4">
                <label for="name" class="form-label">Follow Up por etiqueta</label>
                <select multiple class="form-control js-example-basic-multiple" wire:ignore>
                    @foreach($tags as $tag)
                    <option value="{{ $tag->id }}">{{ $tag->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="col-md-1 mobile-hidden">
            <div class="mt-6">
                <button class="btn btn-success" wire:click="save">+</button>
            </div>
        </div>

        <div class="col-12 col-md-12 w-100 desktop-hidden">
            <div class="mt-6 mb-3">
                <button class="btn btn-success w-100 text-center" wire:click="save">Adicionar</button>
            </div>
        </div>

        @error('error')
        <div class="alert alert-danger" role="alert">
            {{$message}}
        </div>
        @enderror --}}
    </div>

    <div class="row">
        <div class="col-md-12">
            <table class="table table-hover table-striped table-responsive">
                <thead>
                    <tr>
                        <th>Mensagem/ Midia</th>
                        <th>Por etiqueta</th>
                        <th>Tempo de envio</th>
                        <th>Alterar Dias</th>
                        <th>Novo tempo p/ envio</th>
                        <th>Editar Etiquetas</th>
                        <th>Remover</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($mediasRule as $mediaRule)
                    <tr >
                        <td>{{ \Illuminate\Support\Str::limit($mediaRule->media ? $mediaRule->media->description : 'Sem descrição', 100) }}
                        </td>
                        <td>

                            @if (!$mediaRule->tags->isEmpty())
                            @foreach ($mediaRule->tags as $tag)
                            {{ $mediaRule->tags->pluck('name')->implode(', ') }}
                            @endforeach
                            @else
                            Sem etiquetas ( para todos contatos)
                            @endif

                        </td>
                        <td>
                            {{ \Carbon\CarbonInterval::minutes($mediaRule->time)->cascade()->forHumans() }}
                        </td>

                        <td width="10%">
                            <input type="number" id="edit_quantity_days" class="form-control"
                                wire:model="edit_quantity_days"
                                >
                        </td>
                        <td width="10%">
                            <input type="time" id="time " wire:model.defer="edit_time" class="form-control">
                        </td>
                        <td>
                            <select multiple class="form-control edit-tags js-example-basic-multiple" wire:ignore>
                                @foreach($tags as $tag)
                                <option value="{{ $tag->id }}">{{ $tag->name }}</option>
                                @endforeach
                            </select>
                        </td>
                        <td>
                            <div class="hstack gap-2 flex-wrap">
                                <input type="hidden" id="token" value="{{ csrf_token() }}">

                                <button wire:click="update({{ $mediaRule->id }})"
                                    class="text-primary bg-transparent border-0 lh-1" class="text-white border-0 lh-1 "
                                    title="Editar Tempo" data-bs-toggle="tooltip">
                                    <i class="btn btn-success ni ni-check-bold"></i>
                                </button>

                                <button data-id="{{ $mediaRule->id }}" wire:click="delete"
                                    class="text-white border-0 bg-transparent lh-1 btn-delete-item-followUp"
                                    title="Excluir" data-bs-toggle="tooltip">
                                    <i class="btn btn-danger ni ni-fat-delete"></i>
                                </button>
                                </button>
                            </div>
                        </td>

                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</div>

<script>
    document.addEventListener('livewire:initialized', function () {
        // Inicializa o Select2
        let selectTag = $('.js-example-basic-multiple').select2({
            width: '100%',
            allowClear: true,
        });

        let editSelectTag = $('.edit-tags').select2({
            width: '100%',
            allowClear: true,
        });

        // Este CSS pode ser removido e colocado em um arquivo de estilo para melhor organização
        $('.select2-selection--multiple').css('min-height', '50px');

        // Adiciona o listener para atualizar o Livewire
        selectTag.on('change', function (e) {
            let data = $(this).val();
            @this.set('tag_id', data);
        });

        editSelectTag.on('change', function (e) {
            let data = $(this).val();
            @this.set('edit_tag_id', data);
        });

        Livewire.hook('morph.updated', () => {
            $('.js-example-basic-multiple').select2('destroy').select2({
                width: '100%',
                allowClear: true,
                placeholder: 'Selecione as etiquetas globais'
            });
        });

        // Configura o SweetAlert para deletar (permanece o mesmo)
        $(document).on('click', '.btn-delete-item-followUp', function (e) {
            e.preventDefault();
            const itemId = $(this).data('id');

            Swal.fire({
                title: 'Você tem certeza?',
                text: "Você realmente deseja apagar esse registro?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Sim',
                cancelButtonText: 'Não'
            }).then((result) => {
                if (result.isConfirmed) {
                    @this.set('itemId', itemId);
                    @this.call('delete');
                }
            });
        });
    });

</script>