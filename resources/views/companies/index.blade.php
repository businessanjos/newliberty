@extends('layouts.app', ['title' => __('Companies')])
@section('content')
    @include('companies.partials.modals')
    <div class="header  pb-8 pt-5 pt-md-8">
        <div class="container-fluid">
            <div class="header-body">
                <h1 class="mb-3 mt--3">🏢 {{__('Companies')}}</h1>
              <div class="row align-items-center pt-2">
              </div>
            </div>
        </div>
    </div>

    <div class="container-fluid mt--7">      
        <div class="row">
            <div class="col">
                <div class="card shadow">
                    <div class="card-header border-0">
                        <div class="row align-items-center">
                            <div class="col-8">
                                <h3>Filtros:</h3>
                            </div>
                            <div class="col-4 text-right">
    
                                <a href="{{ route('admin.companies.index') }}?downlodcsv=true" class="btn btn-sm bg-ryko text-white">{{ __('Export CSV') }}</a>
                                @if(auth()->user()->hasRole('admin') && config('settings.enable_import_csv'))
                                    <button type="button" class="btn btn-sm btn-primary" data-toggle="modal" data-target="#modal-import-companies">{{ __('Import from CSV') }}</button>
                                @endif
                                
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        @include('partials.flash')
                    </div>
                    @livewire('company-table')
                </div>
            </div>
        </div>
    </div>
    <script type="text/javascript">
        var resUrl="{{ route('admin.companies.edit', 0) }}";
    </script>
@endsection
