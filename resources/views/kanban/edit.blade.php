@extends('layouts.app', ['title' => $title])

@section('content')
<div class="header pb-8 pt-5 pt-md-8">
</div>
<div class="container-fluid mt--7">
    <div class="row">
        <div class="col-xl-12 order-xl-1">
            <div class="card bg-secondary shadow">
                <div class="card-header bg-white border-0">
                    <div class="row align-items-center">
                        <div class="col-8">
                            <h3 class="mb-0">{{ __('Gerenciamento de quadros') }}</h3>
                        </div>
                        <div class="col-4 text-right">
                            <a href="{{ route('kanban.index') }}" class="btn btn-sm btn-primary">{{ __('Voltar para a lista') }}</a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <h6 class="heading-small text-muted mb-4">{{ __('Informações do nicho') }}</h6>
                    @if (session('status'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('status') }}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    @endif
                    <div class="pl-lg-4">
                        <form method="post" action="{{ route('kanban.update', $kanban) }}" autocomplete="off" enctype="multipart/form-data">
                            @csrf
                            @method('put')

                            @include('kanban.partials.form')

                            <div class="d-flex justify-content-end">
                                <button type="submit" class="btn btn-success mt-4">
                                    <i class="fa-solid fa-floppy-disk"></i>
                                    {{ __('Save') }}</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@include('layouts.footers.auth')
@endsection
