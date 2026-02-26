
@extends('layouts.app')
@section('content')
    <div>
    @section('admin_title')
        Configurar Mensagem via template
    @endsection
    <div class="header pb-1 pt-1 pt-md-8"">
    </div>
    <div class="container-fluid">
         <livewire:notifications-templates.create />
    </div>
</div>
@endsection