@extends('layouts.app')
@section('content')
    <div>
        <div class="header pb-5 pt-4 pt-md-6"">
        </div>
        <div class="container-fluid">
            @livewire('products.index')
        </div>
    </div>
@endsection
