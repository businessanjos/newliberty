<div x-data="{ open: @entangle('showModal') }" x-cloak @keydown.escape.window="open = false; $wire.closeModal()">
    <template x-if="open">
        <div
            class="modal fade show d-block"
            tabindex="-1"
            role="dialog"
            style="background-color: rgba(0, 0, 0, 0.5);"
            x-on:click.self="open = false; $wire.closeModal()"
            x-transition>
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h2 class="modal-title">Atribuir Tags</h2>
                        <button type="button" class="btn-close" @click="open = false" wire:click="closeModal"></button>
                    </div>

                    <div wire:loading.block wire:target="openTagsModal" class="modal-body text-center p-5">
                        <div class="spinner-border" role="status">
                            <span class="visually-hidden">Carregando...</span>
                        </div>
                        <p class="mt-2">Carregando dados do contato...</p>
                    </div>

                    <div wire:loading.remove wire:target="openTagsModal">
                       
                    </div>
                    
                </div>
            </div>
        </div>
    </template>
</div>