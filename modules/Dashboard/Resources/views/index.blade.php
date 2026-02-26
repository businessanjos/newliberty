@extends('layouts.app')
@section('admin_title')
    {{ __('Dashboard') }}
@endsection

@section('head')
    <link type="text/css" href="{{ asset('livewire/spinner.css') }}" rel="stylesheet">
@endsection

@section('content')
    <div class="header pb-8 pt-5 pt-md-7">
        <div class="container-fluid">
            <div class="header-body">
                @if (session()->has('error'))
                    <div class="alert alert-danger alert-auto-hide" role="alert">
                        {{ session('error') }}
                    </div>
                @endif

                @if (count($tasks) > 0)
                    @include('dashboard::tasks')
                @endif
                @foreach (config('global.modulesWithDashboardInfo') as $moduleWithDashboardInfo)
                    @include($moduleWithDashboardInfo . '::dashboard')
                @endforeach

                @if(!is_null(session('company_id')))
                    <livewire:companies.dash-mosaic lazy />
                @endif

            </div>
        </div>
    </div>

    <div class="container-fluid mt--6">
        @yield('dashboard_content')
        @yield('dashboard_content2')
        @yield('dashboard_content3')
        @yield('dashboard_content4')
    </div>
@endsection
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>

        $(".alert-auto-hide").fadeTo(4000, 300).slideUp(300);
    </script>
@endpush
