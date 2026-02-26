@extends('layouts.app')

@section('content')
<div class="header  pb-8 pt-5 pt-md-8">
    <div class="container-fluid">
        <div class="header-body">
            <div class="row align-items-center pt-2">
            </div>
        </div>
        <h2>Treinamentos de Agentes IA</h2>
        <p>
            Nessa seção você pode adicionar instruções, exemplos e conhecimento para treinar seu agente de IA, para que
            ele
            saiba como responder seus clientes.
        </p>

        <livewire:training-ai.index />
    </div>
</div>

@endsection
