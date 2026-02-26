@extends('layouts.app', ['title' => 'Modelos'])
@section('content')
    <div class="header  pb-8 pt-5 pt-md-8">
        <div class="container-fluid">
            <div class="header-body">
                <h1 class="mb-3 mt--3"> Modelos</h1>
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

                            </div>
                            <div class="col-4 text-right">
                                <a href="{{ route('admin.openai-model.create') }}" class="btn btn-sm btn-primary">
                                    Adicionar Modelo
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table align-items-center table-flush">
                            <thead >
                                <tr>
                                    <th scope="col"> ID </th>
                                    <th scope="col"> Nome </th>
                                    <th scope="col"> Nome na api </th>
                                    <th scope="col"> Ações </th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($models as $model)
                                    <tr>
                                        <td>
                                            {{ $model->id }}
                                        </td>
                                        <td>
                                            {{ $model->name }}
                                        </td>
                                        <td>
                                            {{ $model->api_name }}
                                        </td>
                                        <td>
                                            <a href="{{route('admin.openai-model.edit', $model->id)}}" class="btn btn-outline-light btn-sm">
                                                <i class="fa-solid fa-pencil"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td>Sem dados</td>
                                    </tr>
                                @endforelse
                            </tbody>

                        </table>
                    </div>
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
