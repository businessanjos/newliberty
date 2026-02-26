<div class="row">
    <div class="col-xl-3 flex-row">
        <div class="nav-wrapper flex-row">
            <div class="card shadow">
                <div class="card-body">
                    <div class="row">
                        <div class="col-12">
                            <ul class="nav nav-pills nav-fill flex-column" id="tabs-icons-text" role="tablist">
                                <li class="nav-item pb-2 px-0 w-100">
                                    <a class="nav-link mb-sm-3 mb-md-0 active" id="personality_tab" data-toggle="tab"
                                        href="#personality" role="tab" aria-controls="personality" aria-selected="true">
                                        <i class="ni ni-favourite-28"></i> Personalidade
                                    </a>
                                </li>
                                @if (auth()->user()->company->getAssistant())
                                <li class="nav-item pb-2 px-0 w-100">
                                    <a class="nav-link mb-sm-3 mb-md-0" id="brain_tab" data-toggle="tab" href="#brain"
                                        role="tab" aria-controls="brain" aria-selected="true">
                                        <i class="ni ni-atom"></i> Cérebro
                                    </a>
                                </li>
                                @endif
                                {{-- <li class="nav-item pb-2 px-0 w-100">
                                    <a class="nav-link mb-sm-3 mb-md-0" id="hability_tab" data-toggle="tab"
                                        href="#hability" role="tab" aria-controls="hability" aria-selected="true">
                                        <i class="ni ni-settings"></i> Habilidades
                                    </a>
                                </li> --}}
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <div class="col-xl-9 mt-3">
        <form method="post" autocomplete="off" enctype="multipart/form-data"
            action="{{ isset($reply) ? route('replies.update', $reply->id)  : route('replies.store') }}">
            @csrf
            @if (isset($reply))
            @method('PUT')
            @endif

            <div class="card shadow">
                <div class="card-body">
                    <div class="tab-content" id="myTabContent">
                        <div class="tab-pane fade show active" id="personality" role="tabpanel"
                            aria-labelledby="personality">
                            <div class="accordion-1">
                                <div class="container">
                                    <div class="row">
                                        <div class="col-md-12 ml-auto">
                                            <div class="accordion my-3" id="personality-accordion">
                                                <div class="card">
                                                    <div class="card-header" id="headingOne">
                                                        <h5 class="mb-0">
                                                            <button class="btn btn-link w-100 text-primary text-left"
                                                                type="button" data-toggle="collapse"
                                                                data-target="#personalityFirst" aria-expanded="true"
                                                                aria-controls="personalityFirst">
                                                                1. Dados do assistente
                                                                <i class="ni ni-bold-down float-right"></i>
                                                            </button>
                                                        </h5>
                                                    </div>

                                                    <div id="personalityFirst" class="collapse show"
                                                        aria-labelledby="headingOne"
                                                        data-parent="#personality-accordion">
                                                        <div class="card-body opacity-8">
                                                            <div
                                                                class="col-md-12 form-group{{ $errors->has('name') ? ' has-danger' : '' }}">
                                                                <label class="form-control-label required"
                                                                    for="name">Nome do
                                                                    assistente</label>
                                                                <input type="text" name="name" id="name"
                                                                    value="{{ $reply->name ?? '' }}"
                                                                    class="form-control form-control-alternative{{ $errors->has('name') ? ' is-invalid' : '' }}"
                                                                    placeholder="Nome do assistente..." value=""
                                                                    autofocus>
                                                                @if ($errors->has('name'))
                                                                <span class="invalid-feedback" role="alert">
                                                                    <strong>{{ $errors->first('name') }}</strong>
                                                                </span>
                                                                @endif
                                                            </div>
                                                            <div
                                                                class="col-md-12 form-group{{ $errors->has('link_schedule') ? ' has-danger' : '' }}">
                                                                <label class="form-control-label required" for="link_schedule">Link para agendamento</label>
                                                                <input type="text" name="link_schedule" id="link_schedule"
                                                                    value="{{ $reply->link_schedule ?? '' }}"
                                                                    class="form-control form-control-alternative{{ $errors->has('link_schedule') ? ' is-invalid' : '' }}"
                                                                    placeholder="Link para agendamento"
                                                                    autofocus>
                                                                @if ($errors->has('link_schedule'))
                                                                <span class="invalid-feedback" role="alert">
                                                                    <strong>{{ $errors->first('link_schedule') }}</strong>
                                                                </span>
                                                                @endif
                                                            </div>
                                                            <div
                                                                class="col-md-12 form-group{{ $errors->has('methods') ? ' has-danger' : '' }}">
                                                                <label class="form-control-label required" for="methods">Métodos</label>
                                                                <input type="text" name="methods" id="methods"
                                                                    value="{{ $reply->methods ?? '' }}"
                                                                    class="form-control form-control-alternative{{ $errors->has('methods') ? ' is-invalid' : '' }}"
                                                                    placeholder="Ex: Harmonização facial, botox, depilação a laser"
                                                                    autofocus>
                                                                @if ($errors->has('methods'))
                                                                <span class="invalid-feedback" role="alert">
                                                                    <strong>{{ $errors->first('methods') }}</strong>
                                                                </span>
                                                                @endif
                                                            </div>
                                                            <div
                                                                class="col-md-12 form-group{{ $errors->has('price') ? ' has-danger' : '' }}">
                                                                <label class="form-control-label required" for="methods">Valor da consulta</label>
                                                                <input type="text" name="price" id="price"
                                                                    value="{{ str_replace('.', ',', $reply->price ?? '') }}"
                                                                    class="form-control form-control-alternative{{ $errors->has('price') ? ' is-invalid' : '' }} money"
                                                                    placeholder="Ex: R$ 100,00"
                                                                    autofocus>
                                                                @if ($errors->has('price'))
                                                                <span class="invalid-feedback" role="alert">
                                                                    <strong>{{ $errors->first('price') }}</strong>
                                                                </span>
                                                                @endif
                                                            </div>
                                                            <div
                                                                class="col-md-12 form-group{{ $errors->has('treatment_price') ? ' has-danger' : '' }}">
                                                                <label class="form-control-label required" for="treatment_price">Valor do tratamento</label>
                                                                <input type="text" name="treatment_price" id="treatment_price"
                                                                    value="{{ str_replace('.', ',', $reply->treatment_price ?? '') }}"
                                                                    class="form-control form-control-alternative{{ $errors->has('treatment_price') ? ' is-invalid' : '' }} money"
                                                                    placeholder="Ex: R$ 100,00 à R$ 1200,00"
                                                                    autofocus>
                                                                @if ($errors->has('treatment_price'))
                                                                <span class="invalid-feedback" role="alert">
                                                                    <strong>{{ $errors->first('treatment_price') }}</strong>
                                                                </span>
                                                                @endif
                                                            </div>
                                                            <div
                                                                class="col-md-12 form-group{{ $errors->has('doctor') ? ' has-danger' : '' }}">
                                                                <label class="form-control-label required" for="doctor">Doutor(a)</label>
                                                                <input type="text" name="doctor" id="doctor"
                                                                    value="{{ $reply->doctor ?? '' }}"
                                                                    class="form-control form-control-alternative{{ $errors->has('doctor') ? ' is-invalid' : '' }}"
                                                                    placeholder="Nome do doutor(a)"
                                                                    autofocus>
                                                                @if ($errors->has('doctor'))
                                                                <span class="invalid-feedback" role="alert">
                                                                    <strong>{{ $errors->first('doctor') }}</strong>
                                                                </span>
                                                                @endif
                                                            </div>
                                                            <!-- <div
                                                                class="col-md-12 form-group{{ $errors->has('behavior') ? ' has-danger' : '' }}">
                                                                <label class="form-control-label required"
                                                                    for="behavior">Comportamento do assistente</label>
                                                                <textarea name="behavior" id="behavior"
                                                                    class="form-control form-control-alternative{{ $errors->has('behavior') ? ' is-invalid' : '' }}"
                                                                    placeholder="Descreva como o assistente deve se comportar"
                                                                    autofocus cols="30" maxlength="1000"
                                                                    rows="3">{{ $reply->behavior ?? '' }}</textarea>
                                                                @if ($errors->has('behavior'))
                                                                <span class="invalid-feedback" role="alert">
                                                                    <strong>{{ $errors->first('behavior')
                                                                        }}</strong>
                                                                </span>
                                                                @endif
                                                            </div> -->                                                           
                                                            <!-- <div
                                                                class="col-md-12 form-group{{ $errors->has('welcome_message') ? ' has-danger' : '' }}">
                                                                <label class="form-control-label" for="name">Mensagem
                                                                    inicial</label>
                                                                <textarea name="welcome_message" id="welcome_message"
                                                                    class="form-control form-control-alternative{{ $errors->has('welcome_message') ? ' is-invalid' : '' }}"
                                                                    placeholder="Mensagem inicial do assistente..."
                                                                    autofocus cols="30"
                                                                    rows="3">{{ $reply->welcome_message ?? '' }}</textarea>
                                                                @if ($errors->has('welcome_message'))
                                                                <span class="invalid-feedback" role="alert">
                                                                    <strong>{{ $errors->first('welcome_message')
                                                                        }}</strong>
                                                                </span>
                                                                @endif
                                                            </div> -->                                                            
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="card">
                                                    <div class="card-header">
                                                        <h5 class="mb-0">
                                                            <button class="btn btn-link w-100 text-primary text-left"
                                                                type="button" data-toggle="collapse"
                                                                data-target="#personalitySecond" aria-expanded="true"
                                                                aria-controls="personalitySecond">
                                                                2. Dados da empresa/produto
                                                                <i class="ni ni-bold-down float-right"></i>
                                                            </button>
                                                        </h5>
                                                    </div>

                                                    <div id="personalitySecond" class="collapse"
                                                        data-parent="#personality-accordion">
                                                        <div class="card-body opacity-8">
                                                            {{-- <div
                                                                class="col-md-12 form-group{{ $errors->has('company_name') ? ' has-danger' : '' }}">
                                                                <label class="form-control-label"
                                                                    for="company_name">Nome da empresa</label>
                                                                <input type="text" name="company_name" id="company_name"
                                                                    class="form-control form-control-alternative{{ $errors->has('company_name') ? ' is-invalid' : '' }}"
                                                                    placeholder="Nome da empresa/produto..." value=""
                                                                    required autofocus>
                                                                @if ($errors->has('company_name'))
                                                                <span class="invalid-feedback" role="alert">
                                                                    <strong>{{ $errors->first('company_name')
                                                                        }}</strong>
                                                                </span>
                                                                @endif
                                                            </div> --}}
                                                            <div
                                                                class="col-md-12 form-group{{ $errors->has('description') ? ' has-danger' : '' }}">
                                                                <label class="form-control-label" for="description">Fale
                                                                    sobre a sua empresa</label>
                                                                <textarea name="description" id="description"
                                                                    class="form-control form-control-alternative{{ $errors->has('description') ? ' is-invalid' : '' }}"
                                                                    placeholder="Descreva um pouco sobre a sua empresa/produto..."
                                                                    autofocus cols="30"
                                                                    rows="3">{{ $reply->description ?? '' }}</textarea>
                                                                @if ($errors->has('description'))
                                                                <span class="invalid-feedback" role="alert">
                                                                    <strong>{{ $errors->first('description')
                                                                        }}</strong>
                                                                </span>
                                                                @endif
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
                        <div class="tab-pane fade show" id="brain" role="tabpanel" aria-labelledby="brain">
                            <div class="accordion-1">
                                <div class="container">
                                    <div class="row">
                                        <div class="col-md-12 ml-auto">
                                            <div class="accordion my-3" id="brain-accordion">
                                                <div class="card">
                                                    <div class="card-header" id="headingOne">
                                                        <h5 class="mb-0">
                                                            <button class="btn btn-link w-100 text-primary text-left"
                                                                type="button" data-toggle="collapse"
                                                                data-target="#brainFirst" aria-expanded="true"
                                                                aria-controls="brainFirst">
                                                                1. Arquivos
                                                                <i class="ni ni-bold-down float-right"></i>
                                                            </button>
                                                        </h5>
                                                    </div>

                                                    <div id="brainFirst" class="collapse show"
                                                        aria-labelledby="headingOne" data-parent="#brain-accordion">
                                                        <div class="card-body opacity-8">
                                                            <div
                                                                class="col-12 col-md-8 form-group{{ $errors->has('name') ? ' has-danger' : '' }}">
                                                                <label class="form-control-label"
                                                                    for="upload_file">Carregue seu arquivo</label>
                                                                <div class="text-center">
                                                                    <input type="file"
                                                                        class="form-control form-control-file"
                                                                        name="upload_file[]" multiple>
                                                                </div>
                                                            </div>
                                                            @if (isset($reply) && $reply->files->count() > 0)
                                                            <div class="col-md-12">
                                                                <table class="table">
                                                                    <tr>
                                                                        <th>Nome</th>
                                                                        <th>Data de criação</th>
                                                                        <th>Ações</th>
                                                                    </tr>

                                                                    @foreach ($reply->files as $file)
                                                                    <tr>
                                                                        <td><a href="{{ Storage::disk('public_uploads')->url($file->url) }}"
                                                                                target="_blank">{{ $file->name }}</a>
                                                                        </td>
                                                                        <td width="50" align="center">{{
                                                                            $file->created_at->format('d/m/Y') }}</td>
                                                                        <td width="10" align="center">
                                                                            <a href="{{ route('replyFile.delete',$file->id) }}"
                                                                                class="btn btn-danger btn-sm swal-delete"
                                                                                data-title="Remover arquivo"
                                                                                data-text="Você deseja realmente excluir esse arquivo?">
                                                                                {{ __('Delete') }}
                                                                            </a>
                                                                        </td>
                                                                    </tr>
                                                                    @endforeach
                                                                </table>
                                                            </div>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="card">
                                                    <div class="card-header" id="instrucao">
                                                        <h5 class="mb-0">
                                                            <button class="btn btn-link w-100 text-primary text-left"
                                                                type="button" data-toggle="collapse"
                                                                data-target="#brainSecond" aria-expanded="true"
                                                                aria-controls="brainSecond">
                                                                2. Textos de instrução
                                                                <i class="ni ni-bold-down float-right"></i>
                                                            </button>
                                                        </h5>
                                                    </div>

                                                    <div id="brainSecond" class="collapse" aria-labelledby="instrucao"
                                                        data-parent="#brain-accordion">
                                                        <div class="card-body opacity-8">
                                                            <div
                                                                class="col-md-12 form-group{{ $errors->has('instructions') ? ' has-danger' : '' }}">
                                                                <label class="form-control-label"
                                                                    for="instructions">Instruções para o seu
                                                                    assistente</label>
                                                                <textarea name="instructions" id="instructions"
                                                                    class="form-control form-control-alternative{{ $errors->has('instructions') ? ' is-invalid' : '' }}"
                                                                    placeholder="Comportamento do assistente..."
                                                                    autofocus cols="30" maxlength="10000"
                                                                    rows="3">{{ $reply->instructions ?? '' }}</textarea>
                                                                @if ($errors->has('instructions'))
                                                                <span class="invalid-feedback" role="alert">
                                                                    <strong>{{ $errors->first('instructions')
                                                                        }}</strong>
                                                                </span>
                                                                @endif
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
                        <div class="tab-pane fade show" id="hability" role="tabpanel" aria-labelledby="hability">
                            <div class="row">
                                Habilidades
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="text-center">
                <button type="submit" class="btn btn-success mt-4">{{ __('Save') }}</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    $(document).on('click', '.swal-delete', function(e){
        e.preventDefault();
        var $this = $(this);
        var url = $this.attr('href');

        Swal.fire({
            title: $this.data('title'),
            text: $this.data('text'),
            confirmButtonColor: '#000000',
            showLoaderOnConfirm: true,
            showConfirmButton: true,
            showCancelButton: true,
            confirmButtonText: 'Sim',
            cancelButtonText: 'Cancelar',
            buttons: {
                confirm: $('.yesVariable').val(),
                cancel: $('.noVariable').val()
            }
        }).then(function (result) {
            if(result.isConfirmed) {
                $.get(url);
                window.location.reload();
            }
        });
    });

    $('.money').inputmask({regex: "[0-9]+,[0-9]{1,2}"});
</script>
@endpush