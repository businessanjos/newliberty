@extends('layouts.app', ['title' => 'Editar agenda'])

@section('content')
    <div class="header  pb-8 pt-5 pt-md-8">
    </div>
    <div class="container-fluid mt--7">
        @if (session('error'))
            <div class="alert alert-danger" role="alert">
                {{ session('error') }}
            </div>
        @endif

        @if (session('success'))
            <div class="alert alert-success" role="alert">
                {{ session('success') }}
            </div>
        @endif
        <div class="row">
            <div class="col-xl-12 order-xl-1">
                <div class="card bg-secondary shadow">
                    <div class="card-header  border-0">
                        <div class="row align-items-center">
                            <div class="col-11">
                                <h3 class="mb-0"> Configurações da agenda do seu estabelecimento </h3>
                            </div>
                            <div class="col-1">
                                <a href="{{ route('ai-training.index') }}"
                                    class="btn btn-sm btn-primary">{{ __('Voltar') }}</a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <livewire:agenda.edit :$establishment_id :$agenda_id />
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
