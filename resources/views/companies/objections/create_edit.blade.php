@extends('layouts.app')
@section('content')
    <div>
        @section('admin_title')
            Objeções
        @endsection
    <div class="header pb-6"">
    </div>

    <div class="container-fluid">
        @include('companies.objections.partials.form')
    </div>
</div>
@endsection
