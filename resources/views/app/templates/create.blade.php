@extends('layouts.app', ['title' => 'Novo template'])

@section('content')
<div class="header bg-transparent-default pb-6 pt-5 pt-md-8"">
</div>
<div class=" container-fluid mt--7">
    @include('app.templates.partials.form')
</div>
@endsection