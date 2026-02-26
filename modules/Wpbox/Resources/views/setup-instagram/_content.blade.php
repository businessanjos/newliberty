<div class="flex">
    @include('wpbox::setup-instagram.tutorial')
    <div class="col-3 position-fixed right-6">
        <div class="card">
            <div class="card-header">
                Integração com o Instagram
            </div>

            <div class="card-body">
                @if (isset($company) && !$company->getConfig('instagram_access_token', null))
                    <button onclick="launchInstagramAppSignup()"
                        class="btn btn-primary btn-lg d-flex align-items-center">
                        <div class="loader mr-3" style="display: none"></div>
                        Entrar com Instagram
                    </button>
                @endif
                @if (isset($company) && $company->getConfig('instagram_settings_done', null) === 'yes')
                    <div class="alert alert-success" role="alert">
                        Integração com Instagram configurada com sucesso!
                    </div>
                    <div class="text-right">
                        <a href="#" class="btn btn-sm btn-danger btn-revoke" data-url="{{ route('instagram.revoke') }}">Revogar acesso</a>
                    </div>
                @elseif (isset($company) && $company->getConfig('instagram_access_token', null))
                    <div class="alert alert-warning" role="alert">
                        Configuração do Instagram em andamento ou incompleta. Por favor, tente novamente.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
