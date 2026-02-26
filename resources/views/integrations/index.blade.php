@extends('layouts.app', ['title' => 'Integrações'])

@section('content')
<div class="header pb-6 pt-5 pt-md-8"">
</div>
<div class=" container-fluid mt--7">
    @livewire('integrations.index')
</div>
@endsection
