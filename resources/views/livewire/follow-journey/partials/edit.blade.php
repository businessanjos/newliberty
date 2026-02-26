@extends('layouts.app')
@section('content')
    <div>
    @section('admin_title')
        Editar Jornada
    @endsection
    <div class="header pb-1 pt-1 pt-md-8"">
    </div>
    <div class="container-fluid">
        @livewire('follow-up-rules-media.create', ['journeyId' => $journeyId])
    </div>
</div>
@endsection
