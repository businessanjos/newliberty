@extends('layouts.app', ['title' => __('Whatsapp Setup')])

@section('head')
<link type="text/css" href="{{ asset('livewire/spinner.css') }}" rel="stylesheet">

<style>
    .btn-instagram-outline {
        --ig-pink: #fa63ff !important;

        color: var(--ig-pink) !important;
        background-color: transparent !important;
        border: 1px solid var(--ig-pink) !important;

        transition: color .15s ease-in-out,
                    background-color .15s ease-in-out,
                    border-color .15s ease-in-out,
                    box-shadow .15s ease-in-out;
    }

    .btn-instagram-outline:hover,
    .btn-instagram-outline:focus {
        color: #fff !important;
        background-color: var(--ig-pink) !important;
        border-color: var(--ig-pink) !important;
        text-decoration: none !important;
    }

    .btn-instagram-outline:active,
    .btn-instagram-outline.active {
        color: #fff;
        background-color: var(--ig-pink);
        border-color: var(--ig-pink);
    }

    .btn-instagram-outline:focus-visible {
        box-shadow: 0 0 0 .2rem rgba(250, 99, 255, .35);
    }

     .btn-outline-success {
        --ig-green: rgb(5, 177, 5) !important;

        color: var(--ig-green) !important;
        background-color: transparent !important;
        border: 1px solid var(--ig-green) !important;

        transition: color .15s ease-in-out,
                    background-color .15s ease-in-out,
                    border-color .15s ease-in-out,
                    box-shadow .15s ease-in-out;
    }

    .btn-outline-success:hover,
    .btn-outline-success:focus {
        color: #fff !important;
        background-color: var(--ig-green) !important;
        border-color: var(--ig-green) !important;
        text-decoration: none !important;
    }

</style>
@endsection

@push('scripts')
  @include('wpbox::setup-instagram._scripts')
@endpush

@section('content')
<div class="header pb-1 pt-1 pt-md-7">
    <div class="container-fluid">
        <div class="header-body mt-5 d-flex justify-content-between align-items-center">
            <div>
                <h1 class="mb-3 mt--3">🔗 Conexões</h1>
                <p class="text-muted">Gerencie múltiplas conexões de WhatsApp, Instagram e outros canais</p>
            </div>

            <div class="d-flex gap-2">
                <button class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#evolutionConnectModal">
                    WhatsApp Web
                </button>
                <a class="btn btn-outline-success" data-bs-toggle="modal" data-bs-target="#modalFacebook">
                    WhatsApp Oficial
                </a>
                @if(session('company_id') == 28 || session('company_id') == 12 || session('company_id') == 157 || session('company_id') == 204 || session('company_id') == 218 || session('company_id') == 114 || session('company_id') == 13)
                    <a class="btn btn-instagram-outline"
                    data-bs-toggle="modal"
                    data-bs-target="#modalInstagram">
                        Instagram
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>


<div class="container-fluid">

    <livewire:connections.index lazy />

    <div class="d-flex align-items-center justify-content-start mb-2">
        <span class="d-inline-block align-middle">
            <i class="bi bi-robot mr-2" style="color: #f49f00"></i>
            <span class="align-middle">WhatsApp Web</span>
        </span>
    </div>

    <div class="row">
        <div class="col-lg-4 col-sm-12 col-md-5 mb-4">
            <livewire:evolution.card-status lazy :company="$company" />
        </div>
    </div>

    <div class="d-flex align-items-center justify-content-start mb-2">
        <span class="d-inline-block align-middle">
            <i class="bi bi-robot mr-2" style="color: #6d9b02"></i>
            <span class="align-middle">WhatsApp Oficial</span>
        </span>
    </div>

    <div class="row">
        <div class="col-lg-4 col-sm-12 col-md-5 mb-4">
            <div class="card shadow max-height-vh-70 overflow-auto overflow-x-hidden"
                style="border-top: 1px solid #6d9b02">
                <div class="card-body overflow-auto overflow-x-hidden scrollable-div">
                    @if ($company->getConfig('whatsapp_settings_done', 'no') != 'yes')
                    <div>
                        <strong class="text-danger">{{ __('Not connected!') }}</strong>
                        <br>
                        Por favor conclua todas as etapas para se conectar.
                    </div>

                    @else
                    <div>
                        <strong class="text-success">{{ __('Success!') }}</strong>
                        <br>
                        WhatsApp Oficial! conectado com sucesso! Agora você pode utilizar o sistema normalmente.
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    @if(session('company_id') == 28 || session('company_id') == 12 || session('company_id') == 157 || session('company_id') == 204 || session('company_id') == 218 || session('company_id') == 114 || session('company_id') == 13)
        <div class="d-flex align-items-center justify-content-start mb-2">
            <span class="d-inline-block align-middle">
                <i class="bi bi-robot mr-2" style="color: #fa63ff"></i>
                <span class="align-middle">Instagram</span>
            </span>
        </div>

        <div class="row">
            <div class="col-lg-4 col-sm-12 col-md-5 mb-4">
                <div class="card shadow max-height-vh-70 overflow-auto overflow-x-hidden"
                    style="border-top: 1px solid #fa63ff">
                    <div class="card-body overflow-auto overflow-x-hidden scrollable-div">
                        @if ($company->getConfig('instagram_settings_done', 'no') != 'yes')
                            <div>
                                <strong class="text-danger">{{ __('Not connected!') }}</strong>
                                <br>
                                Por favor conclua todas as etapas para se conectar.
                            </div>
                        @else
                            <div>
                                <strong class="text-success">{{ __('Success!') }}</strong>
                                <br>
                                Instagram conectado com sucesso! Agora você pode utilizar o sistema normalmente.
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endif

    <div class="modal fade" id="evolutionConnectModal" tabindex="-1" aria-labelledby="evolutionConnectLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <!-- AQUI: fullscreen -->
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title" id="evolutionConnectLabel">WhatsApp Web</h1>
                    <button type="button" class="text-danger" data-bs-dismiss="modal">X</button>
                </div>
                <div class="modal-body">
                    <div class="container-fluid">
                    <div class="card shadow max-height-vh-80 overflow-auto overflow-x-hidden">
                        <div class="card-body overflow-auto overflow-x-hidden scrollable-div" ref="scrollableDiv">

                            {{-- @if (isset($company) && $company->getConfig('meta_access_token', 'no') == 'no')
                            <button onclick="launchWhatsAppSignup()" class="btn btn-primary btn-lg">Entrar com
                                Facebook</button>
                            <hr>
                        @endif --}}

                            <livewire:evolution.connect-wpp lazy :personalToken="$token" :company="$company" />

                        </div>
                    </div>
                    </div>


                </div>

            </div>
        </div>
    </div>

    <div class="modal fade" id="modalFacebook" tabindex="-1" aria-labelledby="modalFacebookLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg modal-facebook">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title" id="modalFacebookLabel">Facebook</h1>
                    <button type="button" class="text-danger" data-bs-dismiss="modal">X</button>
                </div>
                <div class="modal-body">
                    <div class="container-fluid">
                        <div class="card shadow max-height-vh-80 overflow-auto overflow-x-hidden">
                            <div class="card-body overflow-auto overflow-x-hidden scrollable-div" ref="scrollableDiv">
                                @include('wpbox::setup-api-oficial._content', ['company' => $company ?? null, 'wabaPhoneData' => 'null'])
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalInstagram" tabindex="-1" aria-labelledby="modalInstagramLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg modal-instagram">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title" id="modalInstagramLabel">Instagram</h1>
                    <button type="button" class="text-danger" data-bs-dismiss="modal">X</button>
                </div>
                <div class="modal-body">
                    <div class="container-fluid">
                        <div class="card shadow max-height-vh-80 overflow-auto overflow-x-hidden">
                            <div class="card-body overflow-auto overflow-x-hidden scrollable-div" ref="scrollableDiv">
                                @include('wpbox::setup-instagram._content', ['company' => $company ?? null])
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div>

    </div>
</div>
@endsection

<script>
    window.fbAsyncInit = function () {
        FB.init({
            appId: '{{config("meta.app_id")}}',
            autoLogAppEvents: true,
            xfbml: true,
            version: 'v23.0'
        });
    };

    document.addEventListener("DOMContentLoaded", function () {
        document.getElementById("toggleConnect").addEventListener("click", function () {
            const connectDiv = document.getElementById("evolutionConnect");
            connectDiv.classList.toggle("d-none");
        });
    });

</script>
<script async defer crossorigin="anonymous" src="https://connect.facebook.net/en_US/sdk.js"></script>

<script>
    window.addEventListener('message', (event) => {
        /* store the data from this event in local state */
    });

    const fbLoginCallback = (response) => {
        if (response.authResponse && response.authResponse.code) {
            const code = response.authResponse.code;

            // Envia o code para o backend
            fetch('/auth/facebook/fetch', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        code
                    })
                })
                .then(res => res.json())
                .then(data => {
                    console.log('Token recebido:', data);
                });
        }
    };


    const launchWhatsAppSignup = () => {
        // Launch Facebook login
        FB.login(fbLoginCallback, {
            config_id: '{{config("meta.config_id")}}', // configuration ID goes here
            response_type: 'code', // must be set to 'code' for System User access token
            override_default_response_type: true, // when true, any response types passed in the "response_type" will take precedence over the default types
            extras: {
                setup: {},
            }
        });
    }

</script>

<style>
#modalInstagram .modal-instagram {
  max-width: 100vw;
  width: 100vw;
}

#modalFacebook .modal-facebook {
  max-width: 100vw;
  width: 100vw;
}

@media (min-width: 1400px) {
  #modalInstagram .modal-instagram {
    max-width: 1400px;
    width: 1400px;
  }
}

@media (min-width: 1400px) {
  #modalFacebook .modal-facebook {
    max-width: 1400px;
    width: 1400px;
  }
}

</style>
