@extends('layouts.app', ['title' => __('Importar Contato')])

@section('content')

<div class="header py-5"></div>

<div class="container-fluid">
    <div class="d-flex flex-column">

        <div class="card">
            <div class="card-body">
                <form class="form" action="{{ route('importContact') }}" method="post" id="contactImport" enctype="multipart/form-data">
                    @csrf

                    <div class="d-flex justify-content-end mb-3">
                        <strong class="text-danger">(*)</strong> <strong>&nbsp;Campo obrigatório</strong>
                    </div>

                    {{-- Sucesso --}}
                    @if (session('success'))
                        <div class="alert alert-success">
                            <p>{{ session('success') }}</p>
                        </div>
                    @endif

                    {{-- Erros --}}
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    @if(trim($error) !== '')
                                        <li>{{ $error }}</li>
                                    @endif
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="mb-4">
                        <label class="form-label fw-semibold">
                            <span class="required">Importação de Contatos</span>
                            <i class="fa fa-info-circle ms-1" title="A extensão do arquivo deve ser planilha de excel" data-bs-toggle="tooltip"></i>
                        </label>
                        <input class="form-control" name="importar" type="file" id="formFile" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Ordem das Colunas para Importação</label>
                        <div class="table-responsive">
                            <table class="table table-bordered text-nowrap">
                                <thead class="">
                                    <tr>
                                        <th>Nome <i class="fa fa-info-circle ms-1"></i></th>
                                        <th>Telefone <i class="fa fa-info-circle ms-1"></i></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Bianca Yasmin Maria Gomes</td>
                                        <td>5595997352395 (ddi + ddd + telefone)</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="d-flex flex-column flex-md-row justify-content-start gap-3 mt-">
                        <div class="mb-4 col-6">
                            <label class="form-label">Selecione Etiqueta</label>
                            <select multiple class="form-control js-example-basic-multiple" name="tag_id[]">
                                @foreach($tags as $tag)
                                    <option value="{{ $tag->id }}">{{ $tag->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-4 col-3">
                            <label class="form-label required">Selecione Canal</label>
                            <select class="form-control " name="is_oficial">
                                <option value="" selected>Selecione o Canal</option>
                                <option value="1">WhastApp Oficial</option>
                                <option value="0">WhatsApp Web</option>
                            </select>
                            @error('is_oficial')
                                <span class="text-danger small">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="mb-4 col-3">
                            <label class="form-label ">Selecione Atendente</label>
                            <select class="form-control " name="attendant_id">
                                <option value="" selected>Selecione o Atendente</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                                @endforeach
                            </select>
                            @error('is_oficial')
                                <span class="text-danger small">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="d-flex flex-column flex-md-row justify-content-between gap-3 mt-4">
                        <div class="text-center text-md-start">
                            <a href="{{ route('download.example') }}" class="btn btn-outline-primary w-100 w-md-auto">Baixar Planilha de Exemplo</a>
                            <p class="mt-2 text-muted small">Campos em amarelo na planilha são de preenchimento obrigatório</p>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-outline-success" id="importBtn">
                                <i class="fa fa-upload"> </i>IMPORTAR
                            </button>
                            <button type="button" class="btn btn-outline-primary" id="exportBtn">
                                <i class="fa fa-download"> </i>EXPORTAR
                            </button>
                        </div>
                    </div>

                </form>
                
            </div>
        </div>
    </div>
</div>

@endsection

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    /* Altura mínima do select */
    .select2-container--default .select2-selection--multiple {
        min-height: 50px;
        padding: 5px;
        font-size: 14px;
    }

    .select2-container--default .select2-selection--multiple .select2-selection__rendered li {
        line-height: 30px;
    }

    .select2-container--default .select2-selection--multiple .select2-selection__choice {
        line-height: 25px;
    }

    /* Responsivo */
    @media (max-width: 576px) {
        .select2-container--default .select2-selection--multiple {
            font-size: 14px;
        }
    }
</style>
@endpush

@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    $(document).ready(function () {
        // Inicializa Select2 imediatamente
        $('.js-example-basic-multiple').select2({
            width: '100%',
            allowClear: true
        });

        // Garante que o select esteja aberto ao clicar
        $('.js-example-basic-multiple').on('select2:open', function () {
            $('.select2-dropdown').css('z-index', 9999);
        });

        // Ativa/desativa botão de submit baseado no arquivo
        $('#formFile').on('change', function () {
            const hasFile = $(this).val();
            $('.btn-disable').prop('disabled', !hasFile);
        });

        // Feedback de carregamento ao enviar formulário
        $('#contactImport').on('submit', function () {
            const $btn = $(this).find('button[type="submit"]');
            $btn.html("<span class='spinner-border spinner-border-sm'></span> Processando...");
            $btn.prop('disabled', true);
        });

        $('#exportBtn').on('click', function() {
            const form = $('#contactImport');
            const url = "{{ route('download-contacts-by-channel') }}";

            // Cria um formulário temporário para enviar os mesmos dados para export
            const tempForm = $('<form>').attr({
                action: url,
                method: 'get'
            }).appendTo('body');

            // Pega os valores do select de tags
            form.find('select[name="tag_id[]"] option:selected').each(function() {
                tempForm.append($('<input>').attr({
                    type: 'hidden',
                    name: 'tag_id[]',
                    value: $(this).val()
                }));
            });

            // Pega o valor do canal
            tempForm.append($('<input>').attr({
                type: 'hidden',
                name: 'is_oficial',
                value: form.find('select[name="is_oficial"]').val()
            }));

            tempForm.submit();
        });

    });
</script>
@endpush

