<div>
    <div class="header pb-1 pt-1 pt-md-7">
        <div class="row justify-content-center container-fluid">
            <div class="header-body">
                <h1 class="mt-sm-5 mb-3 mt-md-5 mt-lg-5 mt-5">Sincronizar PipeDrive</h1>
            </div>
        </div>
    </div>
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-lg-12 col-md-7">
                <div class="card shadow overflow-x-hidden" style="min-height: 50vh">
                    <div class="card-body overflow-x-hidden scrollable-div d-flex align-items-center justify-content-center" ref="scrollableDiv">
                        
                        <div class="row justify-content-center">
                            <div class="col-12 d-flex flex-row align-items-center justify-content-center">
                                <img src="{{ Storage::disk('s3')->url('pipedrive.png') }}" class="img-fluid " style="height: 100px;">
                            </div>

                            @if($company->pipedrive_token == null)
                                <div class="d-flex align-items-center flex-column">
                                    <h1 class="text-center">Sincronize seu Liberty com a sua conta PipeDrive!</h1>
                                    <div class="col-12 w-auto mt-3">
                                        <button type="button" class="btn btn-primary text-white" data-bs-toggle="modal" data-bs-target="#modalPipedriveToken">
                                            <span>Sincronizar</span>
                                        </button>
                                    </div>
                                </div>
                            @endif

                            @if($company->pipedrive_token)
                                <div class="d-flex align-items-center flex-column">
                                    <h1 class="text-center text-success">Sua conta já está sincronizada com o PipeDrive!</h1>
                                    <div class="mb-2 col-12 d-flex flex-row align-items-center justify-content-center mt-3">
                                        
                                        <button 
                                            type="button"
                                            class="btn btn-danger text-white" 
                                            onclick="confirmDisconnect()" >
                                            <span>Desconectar</span>
                                        </button>

                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div wire:ignore.self class="modal fade" id="modalPipedriveToken" tabindex="-1" role="dialog" aria-labelledby="modalPipedriveLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalPipedriveLabel">Conectar PipeDrive</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="tokenInput">Insira seu Token API do PipeDrive</label>
                        <input 
                            type="text" 
                            class="form-control @error('token') is-invalid @enderror" 
                            id="tokenInput" 
                            wire:model="token" 
                            placeholder="Ex: 5690d..."
                        >
                        @error('token') 
                            <span class="text-danger small">{{ $message }}</span> 
                        @enderror
                    </div>
                    <div class="col-12 d-flex flex-row align-items-center justify-content-center">
                        <img src="{{ Storage::disk('s3')->url('tutorialpipe.png') }}" >
                    </div>
                    <div class="text-muted mt-2">
                        <i class="fas fa-info-circle"></i> Você pode encontrar este token nas configurações da sua conta PipeDrive.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    
                    <button type="button" class="btn btn-primary" wire:click="saveToken" wire:loading.attr="disabled">
                        <span wire:loading.remove wire:target="saveToken">Salvar Token</span>
                        <span wire:loading wire:target="saveToken">Salvando...</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('livewire:initialized', () => {
            @this.on('close-pipedrive-modal', (event) => {
                var myModalEl = document.getElementById('modalPipedriveToken');
                var modal = bootstrap.Modal.getInstance(myModalEl);
                if (modal) {
                    modal.hide();
                }
            });
        });

        function confirmDisconnect() {
            Swal.fire({
                title: 'Tem certeza?',
                text: "Você irá desconectar a integração com o PipeDrive.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Sim, desconectar!',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    @this.call('disconnect');
                }
            })
        }
    </script>
</div>