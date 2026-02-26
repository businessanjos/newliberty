@extends('layouts.app', ['title' => 'Novo bot'])
@section('content')
<div class="header pb-6 pt-5 pt-md-8"">
</div>
<div class=" container-fluid mt--7">
    @include('app.replies.partials.form', compact('reply'))
</div>
@endsection