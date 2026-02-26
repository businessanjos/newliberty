@extends('layouts.app', ['title' => 'Cadastrar follow up'])

@section('content')
    @php
        $activeTab = request()->get('tab', 'rules'); // default = rules
    @endphp

    <div class="header pb-7 pt-5 pt-md-8">
        <div class="container-fluid">
            <div class="nav-wrapper">
                <ul class="nav nav-pills nav-fill flex-column flex-md-row" id="res_menagment" role="tablist">

                    <li class="nav-item">
                        <a class="nav-link mb-sm-3 mb-md-0 {{ $activeTab == 'rules' ? 'active' : '' }}"
                        id="tabs-menagment-rules"
                        data-toggle="tab"
                        href="#rules"
                        role="tab"
                        aria-controls="rules"
                        aria-selected="{{ $activeTab == 'rules' ? 'true' : 'false' }}">
                            <i class="ni ni-time-alarm mr-2"></i>Horários de envio
                        </a>
                    </li>

                    @if($followUpRule)
{{--                         <li class="nav-item">
                            <a class="nav-link mb-sm-3 mb-md-0 {{ $activeTab == 'medias' ? 'active' : '' }}"
                            id="tabs-menagment-medias"
                            data-toggle="tab"
                            href="#medias"
                            role="tab"
                            aria-controls="medias"
                            aria-selected="{{ $activeTab == 'medias' ? 'true' : 'false' }}">
                                <i class="ni ni-single-copy-04 mr-2"></i>Biblioteca de Mensagens
                            </a>
                        </li> --}}

                        <li class="nav-item">
                            <a class="nav-link mb-sm-3 mb-md-0 {{ $activeTab == 'rules_medias' ? 'active' : '' }}"
                            id="tabs-menagment-rules_medias"
                            data-toggle="tab"
                            href="#rules_medias"
                            role="tab"
                            aria-controls="rules_medias"
                            aria-selected="{{ $activeTab == 'rules_medias' ? 'true' : 'false' }}">
                                <i class="ni ni-spaceship mr-2"></i>Minhas Jornadas
                            </a>
                        </li>
                    @endif

                </ul>
            </div>
        </div>
    </div>

    <div class="container-fluid mt--7">
        <div class="row">
            <div class="col-xl-12 order-xl-1">
                <div class="card bg-secondary shadow">

                    <div class="card-body">

                        {{-- Exibe mensagens de sucesso ou erro --}}

                        @if (session('error'))
                            <div class="alert alert-danger">
                                <strong>{{ session('error') }}</strong>
                            </div>
                        @endif

                        {{-- Conteúdo das tabs --}}
                        <div class="tab-content" id="tabs-content">
                            <div class="tab-pane fade {{ $activeTab == 'rules' ? 'show active' : '' }}"
                                id="rules" role="tabpanel"
                                aria-labelledby="tabs-menagment-rules">
                                <livewire:follow-up-rules.create lazy />
                            </div>

                            <div class="tab-pane fade {{ $activeTab == 'rules_medias' ? 'show active' : '' }}"
                                id="rules_medias" role="tabpanel"
                                aria-labelledby="tabs-menagment-rules_medias">
                                <livewire:follow-journey.index />
                            </div>

                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('js')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@endsection
