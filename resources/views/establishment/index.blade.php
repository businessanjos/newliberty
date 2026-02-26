@extends('layouts.app', ['title' => 'Meus Estabelecimentos'])
@section('content')
    <div class="header  pb-8 pt-5 pt-md-8">
        <div class="container-fluid">
            <div class="header-body">
                <h1 class="mb-3 mt--3"> Meus Estabelecimentos </h1>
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
                                @if (is_null($allEstablishments) || $numAgendas == 0)
                                    <h3>
                                        Cadastre pelo menos um estabelecimento com agenda antes de começar as suas configurações
                                    </h3>
                                @endif
                            </div>
                            <div class="col-4 text-right">
                                <a href="{{ route('estabelecimentos.create') }}" class="btn btn-sm btn-primary">Adicionar um estabelecimento</a>
                            </div>
                        </div>
                    </div>

                    <livewire:establishment.table />
                    
                    <div class="card-footer py-4">
                        <nav class="d-flex justify-content-end" aria-label="...">

                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script type="text/javascript">
        var resUrl = "{{ route('admin.companies.edit', 0) }}";
    </script>
@endsection
