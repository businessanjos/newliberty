@extends('layouts.app', ['title' => 'Cadastrar template'])

@section('content')
    <div class="header  pb-8 pt-5 pt-md-8">
        <div class="container-fluid">
            <div class="header-body">
                <h1> Minhas campanhas </h1>
                <div class="row align-items-center pt-2">
                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid mt--7">
        <div class="row mb-3">
            <div class="col-md-8">
                <h1 class="page-title fw-semibold fs-18 mb-0"></h1>
            </div>

            <div class="col-md-4 d-flex justify-content-end">
                <a href="{{ route('campaigns.create') }}" class="btn btn-icon btn-primary btn-wave" data-bs-toggle="tooltip"
                    data-bs-placement="top" title="Cadastrar template" style="font-size: 1.5rem">
                    <i class='ni ni-fat-add'></i>
                </a>
            </div>
        </div>
        @if (session('error'))
            <div class="alert alert-danger" role="alert">
                {{ session('error') }}
            </div>
        @endif

        @if (session('success'))
            <div class="alert alert-success" role="alert">
                {{ session('success') }}
            </div>
        @endif

        <livewire:campaigns.index.index/>
    </div>
@endsection
