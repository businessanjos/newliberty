@extends('layouts.app', ['title' => __('Whatsapp Setup')])

@section('head')
    <link type="text/css" href="{{ asset('livewire/spinner.css') }}" rel="stylesheet">
@endsection
@php
    use App\Enums\IntegrationClinicaRyka;
@endphp

@section('content')
    <div class="header pb-1 pt-1 pt-md-7">
        <div class="row justify-content-center container-fluid">
            <div class="header-body">
                <h1 class="mt-sm-5 mb-3 mt-md-5 mt-lg-5 mt-5">Sincronizar Clinica Ryka</h1>
            </div>
        </div>
    </div>
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-lg-12 col-md-7">
                <div class="card shadow overflow-x-hidden" style="min-height: 50vh">
                    <div class="card-body overflow-x-hidden scrollable-div d-flex align-items-center justify-content-center" ref="scrollableDiv">
                        
                        <div class="row justify-content-center">
                            <div class="col-12 d-flex flex-row align-items-center justify-content-center">
                                <img src="{{ Storage::disk('s3')->url('favicon.svg') }}" class="img-fluid " style="height: 100px;">
                            </div>

                            @if($company->integration_clinica_ryka == IntegrationClinicaRyka::NOT_INTEGRATED)
                                <div class="d-flex align-items-center flex-column">
                                    <h1> Sincronize seu Liberty com a sua conta Clinica Ryka!</h1>
                                    <div class="col-12 w-auto">
                                        <a class="btn btn-primary text-white" href="{{ route('integration.syncClinicaRyka', ['company_id' => $company->id]) }}">
                                            <span>
                                                Sincronizar
                                            </span>
                                        </a>
                                    </div>
                                </div>
                            @endif

                            @if($company->integration_clinica_ryka == IntegrationClinicaRyka::INTEGRATED)
                                <div class="d-flex align-items-center flex-column">
                                    <h1>Sua conta já está sincronizada com o Clinica Ryka!</h1>
                                    <div class="mb-2 col-12 d-flex flex-row align-items-center justify-content-center">
                                        <a class="btn btn-primary text-white" href="{{ $clinicaRykaUrl }}" target="_blank">
                                            <span>
                                                Ir para o Clinica Ryka
                                            </span>
                                        </a>
                                        <a class="btn btn-danger text-white" href="{{ route('integration.disconnectClinicaRyka') }}">
                                            <span>
                                                Desconectar
                                            </span>
                                        </a>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
