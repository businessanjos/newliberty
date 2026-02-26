@extends('layouts.app')
@section('content')
    <div>
        @section('admin_title')
            Usuários - Customer Success
        @endsection
    <div class="header pb-6 pt-5 pt-md-8"">
    </div>

    <div class="container-fluid">
        @include('users.support.partials.form')
    </div>
</div>
@endsection
