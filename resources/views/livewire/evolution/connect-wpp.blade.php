<div wire:poll.15s wire:init="generateQRCode"
@if ($qrCode != '') @endif>
    @if ($error != '')
        <div class="alert alert-danger" role="alert">
            {{$error}}
        </div>
    @endif
    <p>
        @if ($status != 'open')
            1. Primeiro abra o seu whatsapp no celular com o número que você deseja disponibilizar no Liberty.
            <br>
            2. Logo após o primeiro passo você deve clicar nos 3 pontinhos, localizado no canto superior direito da sua tela.
            <br>
            3. No menu aberto pelo último passo, clique em "Dispositivos conectados" e depois em "Conectar dispositivo".
            <br>
            4. Agora clique no botão abaixo para gerar o seu QRCode de pareamento.
            <br />
            <div class="row justify-content-center">
                <button class="btn btn-primary mb-3 w-25 text-center" wire:loading.attr='disabled' wire:click='generateQRCode'>
                    <span wire:loading.remove>
                        @if ($qrCode == '')
                            Gerar QRCode
                        @else
                            Atualizar QRCode
                        @endif
                    </span>
                    <span wire:loading wire:target='generateQRCode'>
                        <x-loading.spinner wire:loading.class='rotate-show' wire:target='generateQRCode' />
                    </span>
                </button>
            </div>
            <div class="@if ($qrCode == '') invisible @else visible @endif" x-transition.duration.500ms>
                <span>
                    5. Aponte a camêra do seu celular para ler o QRCode e realizar o pareamento do seu dispositivo
                    <br />
                </span>

                <div class="row justify-content-center align-items-center p-3" style="min-height:300px;">
                    <div class="justify-content-center align-items-center " style="display: flex" wire:loading.remove>
                        <img src="{{ $qrCode }}"
                        wire:loading.remove wire:target='generateQRCode'
                        style="background-color: black; height:300px; width:300px;">
                        
                    </div>
                    <x-loading.spinner wire:loading.class='rotate-show' wire:target='generateQRCode' />
                </div>

                <h4 style="text-align: center">
                    Aguarde alguns instantes para validar se a sua conexão foi realizada com sucesso
                </h4>

            </div>
        @elseif($status == 'open')
            Whatsapp conectado com sucesso!
            <br />
            Caso deseje desconectar o número do whatsapp atual para conectar um novo, clique no botão abaixo e siga as
            etapas.
            <div class="row justify-content-center">
                <button class="btn btn-secondary mb-3 w-50 text-center" wire:loading.disabled wire:target='logoutInstance' wire:click='logoutInstance'>
                    <span wire:loading.remove wire:target='logoutInstance'>
                        Desconectar
                    </span>
                    <div class="spinner-border" wire:target='logoutInstance' wire:loading role="status">
                        <span  class="visually-hidden" >Loading...</span>
                    </div>
                    
                </button>
            </div>
        @endif
    </p>
</div>
