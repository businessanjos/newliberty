@extends('layouts.app', ['title' => __('Orders')])

@section('admin_title')
    {{ $company->name }}
@endsection

@section('content')

<div class="header pb-6 pt-5 pt-md-8">
    <div class="container-fluid">
        <div class="nav-wrapper">
            <ul class="nav nav-pills nav-fill flex-column flex-md-row" id="res_menagment" role="tablist">

                <li class="nav-item">
                    <a class="nav-link mb-sm-3 mb-md-0 active " id="tabs-menagment-main" data-toggle="tab" href="#menagment" role="tab" aria-controls="menagment" aria-selected="true"><i class="ni ni-badge mr-2"></i>{{ __('Dados da empresa')}}</a>
                </li>

            </ul>
        </div>

    </div>
</div>
<div class="container-fluid mt--7">
    <div class="row">
        <div class="col-12">
            <br />
            @include('partials.flash')

            <div class="card bg-secondary shadow">
                <div class="card-header bg-white border-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="mb-0">{{ __('Dados da empresa') }}</h3>
                            @if (config('settings.wildcard_domain_ready'))
                                <small class="text-muted">{{ $company->getLinkAttribute() }}</small>
                            @endif
                        </div>
                        <a class="btn btn-sm btn-success text-white" href="{{ route('admin.companies.loginas', $company) }}">
                            {{ __('Login as') }}
                        </a>
                        <a href="{{ route('admin.companies.index') }}"
                            class="btn btn-sm btn-info">{{ __('Back to list') }}
                        </a>
                                    
                    </div>
                </div>

                <div class="card-body">
                    {{-- Company Info --}}
                    <h6 class="heading-small text-muted mb-3">{{ __('Company information') }} | {{ __('Owner information') }}</h6>
                    <div class="mb-2"><strong>Empresa:</strong> {{ $company->name }}</div>
                    <div class="mb-2"><strong>Proprietario:</strong> {{ $company->user->name }}</div>
                    <div class="mb-2"><strong>Email:</strong> {{ $company->user->email }}</div>
                    <div class="mb-2"><strong>Endereço:</strong> {{ $company->user->address }}</div>
                    <div class="mb-2"><strong>Telefone:</strong> {{ $company->user->phone }}</div>


                    {{-- Plan Info --}}
                    <h6 class="heading-small text-muted mb-3">{{ __('Plano') }}</h6>
                    <div><strong>Plano</strong> {{ $company->user->plan->name ?? '' }}</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
