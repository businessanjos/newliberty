@extends('layouts.app')
@section('content')
    <div>
    @section('admin_title')
        Cadastro de Suporte (CS)
    @endsection
    <div class="header pb-6 pt-5 pt-md-8"">
    </div>
    <div class="container-fluid">
        @livewire('admin.support-table')
    </div>
</div>
@endsection
