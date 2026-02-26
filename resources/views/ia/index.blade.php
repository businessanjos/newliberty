@extends('layouts.app', ['title' => __('Configurações IA')])

@section('admin_title')
    Configurações IA
@endsection

@section('content')
    <div class="header pb-6 pt-5 pt-md-8"">
    </div>
    <div class=" container-fluid mt--7">
        <div class="row">
            <div class="col-xl-3 flex-row">
                <div class="nav-wrapper flex-row">
                    <div class="card shadow">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-12">
                                    <ul class="nav nav-pills nav-fill flex-column" id="tabs-icons-text" role="tablist">
                                        <li class="nav-item pb-2 px-0 w-100">
                                            <livewire:ia.assistant-status />
                                        </li>
                                        @if (auth()->user()->company->getAssistant())
                                            <li class="nav-item pb-2 px-0 w-100">
                                                <a class="nav-link mb-sm-3 mb-md-0" id="brain_tab" data-toggle="tab"
                                                    href="#brain" role="tab" aria-controls="brain"
                                                    aria-selected="true">
                                                    <i class="bi bi-robot"></i> Cérebro
                                                </a>
                                            </li>
                                        @endif

                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="card shadow">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-12">
                                    <ul class="nav nav-pills nav-fill flex-column" id="tabs-icons-text" role="tablist">
                                        <li class="nav-item pb-2 px-0 w-100">
                                            <livewire:ia.campaign-status />
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
            <div class="col-xl-9 mt-3">
                @if (session('success'))
                    <div class="alert alert-success">
                        <strong> {{ session('success') }} </strong>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger">
                        <strong> {{ session('error') }} </strong>
                    </div>
                @endif
                <form method="post" action="{{ route('ia.update', [$company->id]) }}" enctype="multipart/form-data"
                    autocomplete="off">
                    @csrf
                    @method('PUT')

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
                                                                    <button
                                                                        class="btn btn-link w-100 text-primary text-left color-ryko"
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
                                                                            value="{{ $company->ai_config['name'] ?? '' }}"
                                                                            class="form-control form-control-alternative{{ $errors->has('name') ? ' is-invalid' : '' }}"
                                                                            placeholder="Nome do assistente..."
                                                                            value="" autofocus>
                                                                        @if ($errors->has('name'))
                                                                            <span class="invalid-feedback" role="alert">
                                                                                <strong>{{ $errors->first('name') }}</strong>
                                                                            </span>
                                                                        @endif
                                                                    </div>

                                                                    <div
                                                                        class="col-md-12 form-group{{ $errors->has('methods') ? ' has-danger' : '' }}">
                                                                        <label class="form-control-label required"
                                                                            for="methods">Métodos</label>
                                                                        <input type="text" name="methods" id="methods"
                                                                            value="{{ $company->ai_config['methods'] ?? '' }}"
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
                                                                        <label class="form-control-label required"
                                                                            for="methods">Valor da consulta</label>
                                                                        <input type="text" name="price" id="price"
                                                                            value="{{ str_replace('.', ',', $company->ai_config['price'] ?? '') }}"
                                                                            class="form-control form-control-alternative{{ $errors->has('price') ? ' is-invalid' : '' }}"
                                                                            placeholder="Ex: R$ 100,00" autofocus>
                                                                        @if ($errors->has('price'))
                                                                            <span class="invalid-feedback" role="alert">
                                                                                <strong>{{ $errors->first('price') }}</strong>
                                                                            </span>
                                                                        @endif
                                                                    </div>

                                                                    <div
                                                                        class="col-md-12 form-group{{ $errors->has('treatment_price') ? ' has-danger' : '' }}">
                                                                        <label class="form-control-label required"
                                                                            for="treatment_price">Valor do
                                                                            tratamento</label>
                                                                        <input type="text" name="treatment_price"
                                                                            id="treatment_price"
                                                                            value="{{ str_replace('.', ',', $company->ai_config['treatment_price'] ?? '') }}"
                                                                            class="form-control form-control-alternative{{ $errors->has('treatment_price') ? ' is-invalid' : '' }}"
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
                                                                        <label class="form-control-label required"
                                                                            for="doctor">Doutor(a)</label>
                                                                        <input type="text" name="doctor"
                                                                            id="doctor"
                                                                            value="{{ $company->ai_config['doctor'] ?? '' }}"
                                                                            class="form-control form-control-alternative{{ $errors->has('doctor') ? ' is-invalid' : '' }}"
                                                                            placeholder="Nome do doutor(a)" autofocus>
                                                                        @if ($errors->has('doctor'))
                                                                            <span class="invalid-feedback" role="alert">
                                                                                <strong>{{ $errors->first('doctor') }}</strong>
                                                                            </span>
                                                                        @endif
                                                                    </div>

                                                                    <!-- <div class="col-md-12 form-group{{ $errors->has('behavior') ? ' has-danger' : '' }}">
                                                                            <label class="form-control-label required"
                                                                                for="behavior">Comportamento do assistente</label>
                                                                            <textarea name="behavior" id="behavior"
                                                                                class="form-control form-control-alternative{{ $errors->has('behavior') ? ' is-invalid' : '' }}"
                                                                                placeholder="Descreva como o assistente deve se comportar" autofocus cols="30" maxlength="1000"
                                                                                rows="3">{{ $company->behavior ?? '' }}</textarea>
                                                                            @if ($errors->has('behavior'))
    <span class="invalid-feedback" role="alert">
                                                                                <strong>{{ $errors->first('behavior') }}</strong>
                                                                            </span>
    @endif
                                                                        </div> -->

                                                                    <!-- <div class="col-md-12 form-group{{ $errors->has('welcome_message') ? ' has-danger' : '' }}">
                                                                            <label class="form-control-label" for="name">Mensagem
                                                                                inicial</label>
                                                                            <textarea name="welcome_message" id="welcome_message"
                                                                                class="form-control form-control-alternative{{ $errors->has('welcome_message') ? ' is-invalid' : '' }}"
                                                                                placeholder="Mensagem inicial do assistente..." autofocus cols="30" rows="3">{{ $company->welcome_message ?? '' }}</textarea>
                                                                            @if ($errors->has('welcome_message'))
    <span class="invalid-feedback" role="alert">
                                                                                <strong>{{ $errors->first('welcome_message') }}</strong>
                                                                            </span>
    @endif
                                                                        </div> -->
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="card">
                                                            <div class="card-header">
                                                                <h5 class="mb-0">
                                                                    <button
                                                                        class="btn btn-link w-100 text-primary text-left color-ryko"
                                                                        type="button" data-toggle="collapse"
                                                                        data-target="#personalitySecond"
                                                                        aria-expanded="true"
                                                                        aria-controls="personalitySecond">
                                                                        2. Dados da empresa/produto
                                                                        <i class="ni ni-bold-down float-right"></i>
                                                                    </button>
                                                                </h5>
                                                            </div>
                                                            <div id="personalitySecond" class="collapse"
                                                                data-parent="#personality-accordion">
                                                                <div class="card-body opacity-8">
                                                                
                                                                <div>
                                                                    <label class="form-control-label required" for="company_name">Nome da empresa</label>
                                                                    <input type="text" name="company_name" id="company_name"
                                                                        value="{{ $company->name ?? '' }}"
                                                                        class="form-control form-control-alternative{{ $errors->has('company_name') ? ' is-invalid' : '' }}"
                                                                        placeholder="Nome da empresa" >
                                                                </div>

                                                                <div class="form-group{{ $errors->has('personality_id') ? ' has-danger' : '' }}">
                                                                    <label class="form-control-label required" for="personality_id">{{ __('Personalidades para o Nicho') }}</label>
                                                                    <select class="form-control form-control-alternative{{ $errors->has('personality_id') ? ' is-invalid' : '' }}" name="personality_id" id="personality_id" {{ $company->personality_id ? 'disabled' : '' }} >
                                                                        <option value="">Selecione</option>
                                                                        @foreach ($personalities as $personality)
                                                                        <option value="{{ $personality->id }}" {{ $company->personality_id == $personality->id ? 'selected' : '' }}>
                                                                            {{ $personality->name }}
                                                                        </option>
                                                                        @endforeach
                                                                    </select>
                                                                    @if ($company->personality_id)
                                                                        <input type="hidden" name="personality_id" id="personality_id" value="{{ $company->personality_id }}">
                                                                    @endif
                                                                    @if ($errors->has('personality_id'))
                                                                        <span class="invalid-feedback" role="alert">
                                                                            <strong>{{ $errors->first('personality_id') }}</strong>
                                                                        </span>
                                                                    @endif
                                                                </div>

                                                                    <div
                                                                        class="col-md-12 form-group{{ $errors->has('description') ? ' has-danger' : '' }}">
                                                                        <label class="form-control-label"
                                                                            for="description">Fale sobre a sua
                                                                            empresa</label>
                                                                        <textarea name="description" id="description"
                                                                            class="form-control form-control-alternative{{ $errors->has('description') ? ' is-invalid' : '' }}"
                                                                            placeholder="Descreva um pouco sobre a sua empresa/produto..." autofocus cols="30" rows="3">{{ $company->ai_config['description'] ?? '' }}</textarea>
                                                                        @if ($errors->has('description'))
                                                                            <span class="invalid-feedback" role="alert">
                                                                                <strong>{{ $errors->first('description') }}</strong>
                                                                            </span>
                                                                        @endif
                                                                    </div>
                                                                    <div
                                                                        class="col-md-12 form-group{{ $errors->has('lead_profile') ? ' has-danger' : '' }}">
                                                                        <label class="form-control-label"
                                                                            for="lead_profile">Perfil do lead</label>
                                                                        <textarea name="lead_profile" id="lead_profile"
                                                                            class="form-control form-control-alternative{{ $errors->has('lead_profile') ? ' is-invalid' : '' }}"
                                                                            placeholder="Descreva um pouco sobre o perfil do lead que deseja..." autofocus cols="20" rows="2">{{ $company->ai_config['lead_profile'] ?? '' }}</textarea>
                                                                        @if ($errors->has('lead_profile'))
                                                                            <span class="invalid-feedback" role="alert">
                                                                                <strong>{{ $errors->first('lead_profile') }}</strong>
                                                                            </span>
                                                                        @endif
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="card-header">
                                                                <h5 class="mb-0">
                                                                    <button
                                                                        class="btn btn-link w-100 text-primary text-left color-ryko"
                                                                        type="button" data-toggle="collapse"
                                                                        data-target="#personalityThird"
                                                                        aria-expanded="true"
                                                                        aria-controls="personalityThird">
                                                                        3. Estabelecimentos
                                                                        <i class="ni ni-bold-down float-right"></i>
                                                                    </button>
                                                                </h5>
                                                            </div>
                                                            <div id="personalityThird" class="collapse"
                                                                data-parent="#personality-accordion">
                                                                @forelse ($company->establishments as $establishment)
                                                                        <span class="ml-3 my-2 d-inline-block">{{$establishment->name}} </span>
                                                                        @if(is_null($establishment->agenda))
                                                                            <span class="badge badge-danger">Agenda Não Configurada</span>
                                                                        @else
                                                                            <span class="badge badge-success">Agenda Configurada</span>
                                                                        @endif
                                                                    <br>
                                                                @empty
                                                                    <span>Você ainda não tem nenhum estabelecimento cadastrado, cadastre  <a href="{{route('estabelecimentos.create')}}"> aqui </a></span>
                                                                @endforelse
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
                    </div>
                    <div class="text-center">
                        <button type="submit" class="btn btn-dark mt-4 ">{{ __('Save') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            $(document).on('click', '.swal-delete', function(e) {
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
                }).then(function(result) {
                    if (result.isConfirmed) {
                        $.get(url);
                        window.location.reload();
                    }
                });
            });

            $('.money').inputmask({
                regex: "[0-9]+,[0-9]{1,2}"
            });
        </script>
    @endpush
@endsection
