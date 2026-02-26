@extends('layouts.app', ['title' => 'Editar um estabelecimento'])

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
                <div class="card">
                    <div class="card-header border-0">
                        <div class="row align-items-center">
                            <div class="col-8">
                                <h3 class="mb-0">Estabelecimento</h3>
                            </div>
                            <div class="col-4 text-right">
                                <a href="{{ route('ai-training.index') }}"
                                    class="btn btn-sm btn-primary">{{ __('Voltar') }}</a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <h6 class="heading-small text-muted mb-4">Informações do estabelecimento</h6>
                        <livewire:establishment.edit :$establishment_id />
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
