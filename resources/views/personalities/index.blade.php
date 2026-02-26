@extends('layouts.app', ['title' => 'Personalidades'])
@section('content')
    <div class="header  pb-8 pt-5 pt-md-8">
        <div class="container-fluid">
            <div class="header-body">
                <h1 class="mb-3 mt--3"> Personalidades</h1>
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
                                <a href="{{ route('admin.personalities.create') }}" class="btn btn-sm btn-primary">
                                    Adicionar Personalidade
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table align-items-center table-flush">
                            <thead >
                                <tr>
                                    <th scope="col"> ID </th>
                                    <th scope="col"> Personalidade </th>
                                    <th scope="col"> Prompt</th>
                                    <th scope="col"> Ações </th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($personalities as $personality)
                                    <tr>
                                        <td>
                                            {{ $personality->id }}
                                        </td>
                                        <td>
                                            {{ $personality->name }}
                                        </td>
                                        <td>
                                            {{ Str::limit($personality->prompt, 95) }}
                                        </td>
                                        <td>
                                            <a href="{{route('admin.personalities.edit', $personality->id)}}" class="btn btn-sm btn-outline-light">
                                                <i class="fa-solid fa-pencil"></i>
                                            </a>
                                            
                                            {{-- <a href="{{ route('admin.personalities.destroy', $personality->id) }}" class="btn btn-sm btn-icon btn-bg-light btn-active-color-danger btn-confirm-delete">
                                                <i class="ni ni-fat-remove"></i>
                                            </a> --}}
                                            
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
    @push('scripts')
    <script>
    $('.btn-confirm-delete').on('click', function (e) {
        e.preventDefault();

            var $url = $(this).attr('href');
            
            // SweetAlert2 Docs: https://sweetalert2.github.io/
            Swal.fire({
                text: "Você realmente deseja excluir esse registro?",
                icon: "warning",
                showCancelButton: true,
                buttonsStyling: false,
                confirmButtonText: "Sim",
                cancelButtonText: "Não",
                customClass: {
                    confirmButton: "btn fw-bold btn-danger",
                    cancelButton: "btn fw-bold btn-active-light-primary"
                }
            }).then(function (result) {
                if (result.value) {
                    $.ajax({
                        method: 'DELETE',
                        url: $url,
                        data: {
                            '_token': $('#token').val(),
                        },
                    }).fail(function (response) {
                        Swal.fire({
                            text: "Ocorreu um erro ao processar sua solicitação! Tente novamente mais tarde.",
                            icon: "warning",
                            showCancelButton: false,
                            buttonsStyling: false,
                            confirmButtonText: "Aceitar",
                            customClass: {
                                confirmButton: "btn fw-bold btn-danger",
                            }
                        });
                    }).done(function (data) {
                        window.location.reload();
                    });
                }
            });
        });
        </script>
    @endpush
@endsection
