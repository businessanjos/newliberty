<div x-data="{ tab: 'dados' }" >
    <div 
        wire:ignore.self
        class="modal fade"
        role="dialog"
        style="background-color: rgba(0, 0, 0, 0.5);"
        id="modalEditPimba">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header flex-column align-items-start">
                    <h2 class="modal-title">Editar Contato</h2>
                      <button type="button" class="btn-close" id="edit-close-pimba" data-dismiss="modal"></button>
                    <p><small>Adicione as informações completas do contato</small></p>
                </div>

                <div class="modal-body" style="overflow-y: scroll;">
                    @if ($errorMessage)
                        <div class="alert alert-danger alert-auto-hide"  
                        x-data="{ show: true }" 
                        x-show="show">
                            {{ $errorMessage }}
                        </div>
                    @endif

                    <!-- Abas -->
                    <div class="sticky-top shadow-sm overflow-x-auto overflow-y-hidden mb-3 mobile-hidden">
                        <ul class="nav nav-tabs flex-nowrap nav-tabs-compact-mobile">
                            <li class="nav-item">
                                <button class="nav-link {{ $errors->has('basicData.*') ? 'text-danger' : '' }}"
                                        :class="{ 'active': tab === 'dados' }" 
                                        @click="tab = 'dados'">
                                    <i class="fa-regular fa-user"></i>
                                    <span class="text-nowrap">Dados Básicos</span>
                                </button>
                            </li>
                            <li class="nav-item">
                                <button class="nav-link" :class="{ 'active': tab === 'endereco' }" @click="tab = 'endereco'">
                                    <i class="bi bi-geo-alt"></i>
                                    <span class="text-nowrap">Endereço</span>
                                </button>
                            </li>
                            <li class="nav-item">
                                <button class="nav-link" :class="{ 'active': tab === 'profissional' }" @click="tab = 'profissional'">
                                    <i class="fa-solid fa-suitcase"></i>
                                    <span class="text-nowrap">Profissional</span>
                                </button>
                            </li>
                            <li class="nav-item">
                                <button class="nav-link" :class="{ 'active': tab === 'redes' }" @click="tab = 'redes'">
                                    <i class="fa-solid fa-share-nodes"></i>
                                    <span class="text-nowrap">Redes Sociais</span>
                                </button>
                            </li>
                            @if ($customFields && $customFields->count() > 0)
                                <li class="nav-item">
                                    <button class="nav-link" :class="{ 'active': tab === 'personalizados' }" @click="tab = 'personalizados'">
                                        <i class="bi bi-file-earmark-person-fill"></i>
                                        <span class="text-nowrap">Campos Personalizados</span>
                                    </button>
                                </li>
                            @endif
                        </ul>
                    </div>

                    <div class="desktop-hidden mb-4">
                        <button class="btn btn-primary dropdown-toggle w-100" 
                                type="button" 
                                data-bs-toggle="dropdown" 
                                aria-expanded="false" 
                                aria-label="Abrir Menu de Navegação">
                            <i class="fa-solid fa-bars"></i> 
                            Navegação
                        </button>
                        
                        <ul class="dropdown-menu w-95">
                            <li>
                                <a class="dropdown-item" 
                                :class="{ 'active': tab === 'dados' }" 
                                @click="tab = 'dados'" 
                                href="#">
                                    <i class="fa-regular fa-user"></i> 
                                    Dados Básicos
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" 
                                :class="{ 'active': tab === 'endereco' }" 
                                @click="tab = 'endereco'" 
                                href="#">
                                    <i class="bi bi-geo-alt"></i> 
                                    Endereço
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" 
                                :class="{ 'active': tab === 'profissional' }" 
                                @click="tab = 'profissional'" 
                                href="#">
                                    <i class="fa-solid fa-suitcase"></i> 
                                    Profissional
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" 
                                :class="{ 'active': tab === 'redes' }" 
                                @click="tab = 'redes'" 
                                href="#">
                                    <i class="fa-solid fa-share-nodes"></i> 
                                    Redes Sociais
                                </a>
                            </li>
                            
                            @if ($customFields && $customFields->count() > 0)
                                <li>
                                    <a class="dropdown-item" 
                                    :class="{ 'active': tab === 'personalizados' }" 
                                    @click="tab = 'personalizados'" 
                                    href="#">
                                        <i class="bi bi-file-earmark-person-fill"></i> 
                                        Campos Personalizados
                                    </a>
                                </li>
                            @endif
                        </ul>
                    </div>

                    <!-- DADOS BÁSICOS -->
                    <div x-show="tab === 'dados'">
                        <livewire:contacts.components.basic-data.index wire:model.live='basicData' :erros="json_encode($errors->get('basicData.*'))" />
                    </div>

                    <!-- ENDEREÇO -->
                    <div x-show="tab === 'endereco'" x-cloak>
                        <livewire:contacts.components.address.index wire:model.live='address' />
                    </div>

                    <!-- PROFISSIONAL -->
                    <div x-show="tab === 'profissional'" x-cloak>
                        <livewire:contacts.components.professional.index wire:model.live='professional' />
                    </div>

                    <!-- REDES SOCIAIS -->
                    <div x-show="tab === 'redes'" x-cloak>
                        <livewire:contacts.components.networks.index wire:model.live='networks' />
                    </div>

                    <!-- CAMPOS PERSONALIZADOS -->
                    @if ($customFields && $customFields->count() > 0)
                        <div x-show="tab === 'personalizados'" x-cloak>
                            <livewire:contacts.components.custom-fields.index wire:model.live='customFieldValues' :customFields="$customFields" />
                        </div>
                    @endif
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" wire:click="update">Salvar Contato</button>
                </div>
            </div>
        </div>
    </div>
</div>
@script
<script>
    $wire.on('showEditSuccessMessage', () => {
        Swal.fire({
            title: 'Sucesso!',
            text: "Contato atualizado com sucesso!",
            icon: 'success',
            confirmButtonColor: '#3085d6',
            confirmButtonText: 'Ok',
        })
        $('#edit-close-pimba').click()

    })
    
</script>
@endscript