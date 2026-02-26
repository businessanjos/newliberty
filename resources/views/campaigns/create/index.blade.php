@extends('layouts.app', ['title' => 'Cadastrar template'])

@section('head')
    <link type="text/css" href="{{ asset('livewire/spinner.css') }}" rel="stylesheet">
@endsection

@section('content')
    <div class="header  pb-8 pt-5 pt-md-8">
    </div>
    <div class="container-fluid mt--7">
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
        <livewire:campaigns.create.index/>
    </div>
@endsection
