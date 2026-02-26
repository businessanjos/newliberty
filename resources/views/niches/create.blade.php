@extends('layouts.app', ['title' => __('Company Management')])

@section('content')
    @include('companies.partials.header', ['title' => $title])
    <div class="container-fluid mt--7">
        <div class="row">
            <div class="col-xl-12 order-xl-1">
                <div class="card ">
                    <div class="card-header border-0">
                        <div class="row align-items-center">
                            <div class="col-8">
                                <h3 class="mb-0">{{ __('Gerenciamento de nichos') }}</h3>
                            </div>
                            <div class="col-4 text-right">
                                <a href="{{ route('admin.niches.index') }}"
                                    class="btn btn-sm btn-primary">{{ __('Back to list') }}</a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <h6 class="heading-small text-muted mb-4">{{ __('Informações do nicho') }}</h6>
                        <div class="pl-lg-4">
                            <form method="post" action="{{ route('admin.niches.store') }}">
                                @csrf
                                @include('niches.partials.form')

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
