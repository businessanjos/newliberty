@extends('layouts.app', ['title' => 'Meus Templates'])
@section('head')
    <link type="text/css" href="{{ asset('livewire/spinner.css') }}" rel="stylesheet">

    <style>
        .custom-card {
            background: #efe7dd url('https://cloud.githubusercontent.com/assets/398893/15136779/4e765036-1639-11e6-9201-67e728e86f39.jpg') repeat;
            display: flex;
            flex-direction: column-reverse;
        }

        .chat_box_body_other {
            background: whitesmoke;
            padding: 16px 15px;
            color: #666;
            font-weight: 400;
            float: left;
            margin-left: 10px;
            margin: 10px 0;
            margin-bottom: 10px;
            position: relative;
            border-radius: 25px;
        }
    </style>
@endsection
@section('content')
    <div class="header  pb-3 pt-5 pt-md-8">
        <div class="container-fluid">
            <div class="header-body">
                <h1> Meus Templates </h1>
                <div class="row align-items-center pt-2">
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid">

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

        <livewire:templates.index.index />

    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endsection
