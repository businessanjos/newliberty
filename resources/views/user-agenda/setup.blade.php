@extends('layouts.app', ['title' => __('Whatsapp Setup')])

@section('head')
    <link type="text/css" href="{{ asset('livewire/spinner.css') }}" rel="stylesheet">
@endsection

@section('content')
    <div class="header pb-1 pt-1 pt-md-7">
        <div class="row justify-content-center container-fluid">
            <div class="header-body">
                <h1 class="mb-3 mt-3">Google agenda - Usúario</h1>
                <div class="row align-items-center pt-2">
                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-7">
                <div class="card shadow max-height-vh-70 overflow-auto overflow-x-hidden">
                    <div class="card-body overflow-auto overflow-x-hidden scrollable-div" ref="scrollableDiv">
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

                        @if (is_null($user->google_token))
                            <div class="row justify-content-center">
                                <h1>Sincronize as suas agendas clicando no botão</h1>
                                <h3>Antes de cadastrar a sua agenda, por favor sincronize o seu google agenda ao liberty.</h3>
                            </div>
                        @endif
                        @if (!is_null($user->google_token))
                            <div class="row">
                                <div class="col-12">
                                    <h3>Conta Google conectada: {{ $googleEmail }}</h3>

                                    <h4>Agendas disponíveis:</h4>
                                    <ul>
                                        @foreach($calendars as $calendar)
                                            <li>  {{ $calendar->getSummary() }} </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        @endif
                        <div class="row justify-content-center">
                            @if(is_null($user->google_token))
                                <a class="btn btn-primary text-white mb-3" href="{{ route('google.auth') }}">
                                    <span class="d-flex gap-2 justify-content-center">
                                        <svg width="20px" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                            fill="currentColor" viewBox="0 0 18 19">
                                            <path fill-rule="evenodd"
                                                d="M8.842 18.083a8.8 8.8 0 0 1-8.65-8.948 8.841 8.841 0 0 1 8.8-8.652h.153a8.464 8.464 0 0 1 5.7 2.257l-2.193 2.038A5.27 5.27 0 0 0 9.09 3.4a5.882 5.882 0 0 0-.2 11.76h.124a5.091 5.091 0 0 0 5.248-4.057L14.3 11H9V8h8.34c.066.543.095 1.09.088 1.636-.086 5.053-3.463 8.449-8.4 8.449l-.186-.002Z"
                                                clip-rule="evenodd" />
                                        </svg>
                                        Sincronizar
                                    </span>
                                </a>
                            @else
                            <div class="d-flex align-items-center flex-column">
                                <h1> Agenda do google sincronizada com sucesso! </h1>

                                <div class="col-4">
                                    <button class="btn btn-primary text-white mb-3" id="button-disconnect" onclick="disconnect()">
                                        <span class="d-flex gap-2">
                                            <svg width="20px" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                                fill="currentColor" viewBox="0 0 18 19">
                                                <path fill-rule="evenodd"
                                                    d="M8.842 18.083a8.8 8.8 0 0 1-8.65-8.948 8.841 8.841 0 0 1 8.8-8.652h.153a8.464 8.464 0 0 1 5.7 2.257l-2.193 2.038A5.27 5.27 0 0 0 9.09 3.4a5.882 5.882 0 0 0-.2 11.76h.124a5.091 5.091 0 0 0 5.248-4.057L14.3 11H9V8h8.34c.066.543.095 1.09.088 1.636-.086 5.053-3.463 8.449-8.4 8.449l-.186-.002Z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                            Desconectar
                                        </span>
                                    </button>
                                    @if(is_null($user->google_token) || is_null($user->agenda))
                                    <a href="{{route('usuarios.agenda.create', $user->id)}}" class="btn btn-outline-warning btn-sm">
                                        Configurar agenda
                                    </a>
                                    @else
                                    <a href="{{route('usuarios.agenda.edit', [$user->id, $user->agenda->id])}}" class="btn btn-outline-warning btn-sm">
                                        Configurar agenda
                                    </a>
                                    @endif

                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script defer>
    function disconnect() {
        Swal.fire({
            title: "Deseja realmente desconectar esta agenda?",
            showCancelButton: true,
            icon: "warning",
            confirmButtonText: "Desconectar",
            cancelButtonText: "Cancelar",
            confirmButtonColor: '#d33',
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "{{ route('user-agenda.disconnect-agenda') }}",
                    type: 'GET',
                    success: function(response) {
                        Swal.fire({
                            title: "Pronto!",
                            text: response.message,
                            icon: "success",
                            confirmButtonText: "OK"
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.location.href = "{{ route('user-agenda.setup') }}";
                            }
                        });
                    },
                    error: function() {
                        Swal.fire("Erro!", "Ocorreu um problema ao desconectar.", "error");
                    }
                });
            }
        });
    }
</script>
@endpush
