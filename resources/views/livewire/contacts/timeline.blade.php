<div @keydown.escape.window="$wire.closeModal()" :wire:key="'main-contact-modal-wrapper-' . ($contact->id ?? 'none')">

    <livewire:contacts.new-negotiation :contact="$contact" :wire:key="'new-neg-comp-' . ($contact->id ?? 'none')" />
    <livewire:contacts.create-contact-notes :contact="$contact" :wire:key="'new-note-comp-' . ($contact->id ?? 'none')">
    <livewire:contacts.edit-contact-notes>

        @if ($showModal)
            <div class="modal fade show d-block" tabindex="-1" role="dialog"
                style="background-color: rgba(0, 0, 0, 0.5); z-index: 1050;" wire:click.self="closeModal()">

                <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable"
                    style="min-width: 80% !important">
                    <div class="modal-content border-0 shadow-lg">
                        <div class="d-flex flex-column flex-lg-row">
                            <div class="collapse collapse-horizontal" id="horizontal-collapse">
                                <div class="menu-content collapse-menu-negotiation p-2"
                                    style="border-right: 1px solid #303336;">
                                    <livewire:contacts.show-custom-fields :contactId="$contact->id">
                                </div>
                            </div>
                            <div class="flex-grow-1 w-full">
                                <div class="modal-header" style="padding: 1.5rem 1.75rem;">
                                    <button class="btn btn-outline-ryko" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#horizontal-collapse" aria-expanded="false"
                                        aria-controls="horizontal-collapse">
                                        <i class="bi bi-arrow-right icon-closed m-0"></i>

                                        <i class="bi bi-arrow-left icon-opened m-0"></i>
                                    </button>
                                    <span
                                        class="rounded-circle d-inline-flex align-items-center justify-content-center me-2 contact-initials"
                                        style="width: 50px; height: 50px; font-weight: 800; }}">
                                        {{ Str::upper(Str::substr($contact->name, 0, 1)) }}{{ Str::upper(Str::substr(Str::after($contact->name, ' '), 0, 1)) }}
                                    </span>
                                    <div class="d-flex flex-column">
                                        <h1 class="modal-title">{{ $contact->name }}</h1>
                                        <small class="d-flex flex-row align-items-center gap-2">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                class="lucide lucide-phone h-3.5 w-3.5"
                                                data-lov-id="src/components/ContactTimelineModal.tsx:1817:24"
                                                data-lov-name="Phone"
                                                data-component-path="src/components/ContactTimelineModal.tsx"
                                                data-component-line="1817"
                                                data-component-file="ContactTimelineModal.tsx"
                                                data-component-name="Phone"
                                                data-component-content="%7B%22className%22%3A%22h-3.5%20w-3.5%22%7D">
                                                <path
                                                    d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z">
                                                </path>
                                            </svg>
                                            <p class="m-0">
                                                {{ telefone($contact->phone) }}
                                            </p>
                                        </small>
                                    </div>
                                    <button type="button" class="btn-close" wire:click="closeModal()">
                                    </button>
                                </div>

                                <div class="d-flex justify-content-start align-items-center mt-2 gap-2 mb-2"
                                    style="padding: 0 1.75rem">
                                    <div class="quick-actions-timeline w-full d-flex flex-row align-items-center p-3">
                                        <h2 class="m-0 mr-2">
                                            Ações:
                                        </h2>
                                        <button type="button" class="btn btn-sm button-quick-actions"
                                            wire:click="toggleTagModal(true)">
                                            <i class="fa-solid fa-tags me-1"></i> Gerenciar Tags
                                        </button>

                                        <button type="button"
                                            class="btn btn-sm button-quick-actions d-flex flex-row align-items-center gap-2"
                                            wire:click="$dispatchTo('contacts.new-negotiation', 'openModal')">
                                            <i class="bi bi-briefcase"></i>
                                            Novo negócio
                                        </button>

                                        <button type="button" class="btn btn-sm button-quick-actions"
                                            wire:click="$dispatchTo('contacts.create-contact-notes', 'openModalNotes', { contact: {{ $contact }}})">
                                            <i class="bi bi-journal-text"></i> Notas
                                        </button>

                                        @if(session('company_id') == 359 && $this->canGenerateContract)
                                            <button type="button" class="btn btn-sm button-quick-actions"
                                                wire:click="generateContract">
                                                <i class="bi bi-send"></i> Enviar requisição para gerar contrato
                                            </button>
                                        @endif
                                    </div>
                                </div>

                                <div class="modal-body custom-scrollbar" style="max-height: 70vh; overflow-y: auto;">
                                    <div wire:loading.flex wire:target="openTimelineModal" class="text-center p-5">
                                        <div class="spinner-border text-primary" role="status"></div>
                                        <p class="mt-2">Carregando dados do contato...</p>
                                    </div>

                                    <div wire:loading.remove wire:target="openTimelineModal">
                                        @if (isset($contact) && $contact->id)
                                        <div class="negotiations-card mb-4">
                                            <div class="accordion-body p-0">
                                                <div wire:key="neg-container-{{ $contact->id }}" class="mb-4">
                                                    <livewire:contacts.negotiation-list :contact="$contact"
                                                        :wire:key="'neg-list-inner-' . $contact->id" />
                                                </div>
                                            </div>
                                        </div>
                                    @endif

                                        @if ($contact)
                                            <div class="w-full d-flex flex-column mb-3">
                                                @forelse ($this->comportamentos as $item)
                                                    @switch($item['type'])
                                                        @case('note')
                                                            <x-timeline.item-note :item="$item" :loop="$loop" />
                                                            @break

                                                        @case('tag')
                                                            <x-timeline.item-tag :item="$item" :loop="$loop" />
                                                            @break

                                                        @case('create-contact')
                                                            <x-timeline.item-create-contact :item="$item" :loop="$loop" />
                                                            @break
                                                    @endswitch
                                                @empty
                                                    <div class="text-muted">Nenhuma atividade registrada</div>
                                                @endforelse
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                @endif

                @if ($openTagModal)
                    <div class="modal fade show d-block" tabindex="-1"
                        style="background-color: rgba(0, 0, 0, 0.6); z-index: 1060;" wire:click.self="toggleTagModal(false)">
                        <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
                            <div class="modal-content shadow-lg border-0">
                                <div class="modal-header">
                                    <h5 class="modal-title">Gerenciar Tags</h5>
                                    <button type="button" class="btn-close" wire:click="toggleTagModal(false)"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="d-flex flex-wrap gap-2">
                                        @foreach ($allTags as $tag)
                                            @php
                                                $isSelected = in_array($tag->id, $selectedTags);
                                            @endphp
                                            <label
                                                class="d-flex align-items-center justify-content-center border rounded-pill px-3 py-2 fw-semibold"
                                                style="cursor:pointer; transition: all .2s;"
                                                :class="{
                                                    'bg-{{ $tag->color }}': @js(in_array($tag->id, $selectedTags)),
                                                    'text-white': @js(in_array($tag->id, $selectedTags))
                                                }"
                                                :style="{
                                                    borderColor: '{{ $tag->color ?? '#ccc' }}',
                                                    color: @js(in_array($tag->id, $selectedTags)) ?
                                                        'white' : '#6c757d'
                                                }"
                                                wire:key="tag-{{ $tag->id }}"
                                                wire:click.prevent="toggleTag({{ $tag->id }})">

                                                <input type="checkbox" value="{{ $tag->id }}"
                                                    class="form-check-input me-2 d-none" @checked(in_array($tag->id, $selectedTags)) readonly>
                                                @if ($isSelected)
                                                    <i class="fa-solid fa-check me-2" style="font-size: 0.9em;"></i>
                                                @endif
                                                <span>{{ $tag->name }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
        </div>

        @push('scripts')
            <script defer>
                function toggleRotation() {
                    const icon = document.getElementById('arrow-icon');
                    if (icon) {
                        icon.classList.toggle('rotate-180');
                    }
                }

                document.addEventListener('livewire:init', function () {
                    $(document).on('click', '.btn-delete-contact-note', function (e) {
                        e.preventDefault();
                        const $this = $(this);

                        Swal.fire({
                            title: 'Você tem certeza?',
                            text: "Você realmente deseja remover essa nota ?",
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#3085d6',
                            cancelButtonColor: '#d33',
                            confirmButtonText: 'Sim',
                            cancelButtonText: 'Não'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                @this.set('note_id', $this.data('id'));
                                @this.dispatch('deleteContactNote');
                            }
                        });
                    });
                });
            </script>
        @endpush
