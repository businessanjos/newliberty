<div class="card shadow max-height-vh-70 overflow-auto overflow-x-hidden" style="border-top: 1px solid #f18a02">
    <div class="card-body overflow-auto overflow-x-hidden scrollable-div">

        @if ($company->getConfig('evolution_whatsapp_settings_done', 'no') != 'yes')
            <div>
                <strong class="text-danger">{{ __('Not connected!') }}</strong>
                <br>
                Por favor conclua todas as etapas para se conectar.
            </div>
            
        @else
            <div>
                <strong class="text-success">{{ __('Success!') }}</strong>
                <br>
                Whatsapp conectado com sucesso! Agora você pode utilizar o sistema normalmente.
            </div>
        @endif

    </div>
</div>
