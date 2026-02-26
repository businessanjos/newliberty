@extends('layouts.app', ['title' => __('Simulation')])

@section('admin_title')
    Simulação
@endsection

@section('content')
    <div class="pt-5 pb-8 header pt-md-8">
        <div class="container-fluid">
            <div class="header-body">
                <h1 class="mb-3 mt--3">🤖{{__('Simulação')}}</h1>
              <div class="pt-2 row align-items-center">
              </div>
            </div>
        </div>
    </div>

    <div class="container-fluid mt--7">
        <div class="row">
            <div class="col">
                <div class="shadow card">


                </div>
            </div>
        </div>
    </div>
    <script type="text/javascript">
        // var resUrl="{{ route('admin.companies.edit', 0) }}";
    </script>
@endsection
