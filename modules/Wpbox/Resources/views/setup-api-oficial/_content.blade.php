<div class="flex">
    @include('wpbox::setup-api-oficial.tutorial')
    <div class="col-3 position-fixed right-6">
        <div class="card">
            <div class="card-header">
                Integração com o facebook
            </div>

            <div class="card-body">
                @if (isset($company) && !$company->getConfig('meta_access_token', null))
                    <button onclick="launchWhatsAppSignup()"
                        class="btn btn-primary btn-lg d-flex align-items-center">
                        <div class="loader mr-3" style="display: none"></div>
                        Entrar com Facebook
                    </button>
                @endif
                @if (isset($company) && $company->getConfig('whatsapp_settings_done', null) === 'yes')
                    <div class="alert alert-success" role="alert">
                        Integração com WhatsApp configurada com sucesso!
                    </div>
                    @if ($wabaPhoneData)
                        <p><strong>Número do telefone:</strong><br>
                            {{-- {{ format_phone_with_ddi($wabaPhoneData['display_phone_number']) }}</p> --}}
                        <p><strong>Qualidade do telefone:</strong><br>
                            {{-- {!! \App\Enums\WhatsappStatus::tryFrom($wabaPhoneData['quality_rating'])?->toHtml() ?? '<span class="badge bg-dark text-white">N/A</span>' !!}</p> --}}

                    @endif
                    <div class="text-right">
                        <a href="#" class="btn btn-sm btn-danger btn-revoke" data-url="{{ route('facebook.revoke') }}">Revogar acesso</a>
                    </div>
                @elseif (isset($company) && $company->getConfig('meta_access_token', null))
                    <div class="alert alert-warning" role="alert">
                        Configuração do WhatsApp em andamento ou incompleta. Por favor, tente novamente.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
