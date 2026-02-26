@extends('layouts.app', ['title' => __('Companies')])
   
@section('head')
    <link type="text/css" href="{{ asset('livewire/spinner.css') }}" rel="stylesheet">
@endsection
@section('content')
    @include('companies.partials.modals')

    <div class="header pb-8 pt-5 pt-md-8">
        <div class="container-fluid">
            <div class="header-body">
                <div class="row align-items-center pt-2"></div>
            </div>
        </div>
    </div>

    @livewire('kanban-lists.index', ['kanbanId' => $kanbanId])

@endsection
