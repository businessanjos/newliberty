<div class="row" x-data="{ typeStart: '0' }">
    <div class="col-xl-12 order-xl-1">
        <div class="card">
            <div class="card-header border-0">
                <div class="row align-items-center">
                    <div class="col-8">
                        <h2 class="mb-0">Editar lembrete</h2>
                    </div>
                    <div class="col-4 justify-content-end d-flex"x>
                        <a class="btn btn-primary" href="{{ route('reminders.index') }}">
                            Voltar
                        </a>
                    </div>
                </div>
            </div>
            <form wire:submit.prevent="save">
                <div class="card-body">
                    <div class="row g-2 gap-3">
                        <div class="col-3">
                            <span class="text-danger">*</span>
                            <label style="cursor: pointer" for="description">Nome do
                                Lembrete</label>
                            <input class="form-control @error('description') is-invalid @enderror" id="description"
                                name="description" type="text" wire:model.blur="description">
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Seletor de Template -->
                        <div class="col-3">
                            <span class="text-danger">*</span>
                            <label for="types">Tipo do Template</label>
                            <select class="form-control @error('types') is-invalid @enderror" wire:model.live="types"
                                wire:change="loadTemplates">
                                <option value="">Selecionar</option>
                                <option value="3">Lembrete de Consulta</option>
                                <option value="4">Confirmação de Presença</option>
                            </select>
                            @error('types')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-3">
                            <span class="text-danger">*</span>
                            <label style="cursor: pointer" for="startdate">Horas antes do
                                agendamento</label>

                            <input class="form-control @error('hours_before') is-invalid @enderror" name="hours_before"
                                id="hours_before" type="time" wire:model.live="hours_before">
                            @error('hours_before')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="row">
                            <div class="col-3">
                                <span class="text-danger">*</span>
                                <label style="cursor: pointer" for="days_before">Dias antes do agendamento</label>
                                <input wire:model.blur="days_before"
                                    oninput="this.value = this.value.replace(/[^0-9]/g, '');"
                                    class="form-control @error('days_before') is-invalid @enderror" name="days_before"
                                    id="days_before" type="text" max="30" step="1">
                                @error('days_before')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div x-data="{ channel: $wire.entangle('channel') }" class="row col-6">
                                <!-- Seletor de Canal -->
                                <div class="col-6 ">
                                    <span class="text-danger">*</span>
                                    <label for="channel">Canal</label>
                                    <select class="form-control" wire:model.live="channel" wire:change="loadTemplates()"
                                        disabled value="">
                                        <option value="oficial">Oficial</option>
                                        <option value="web">Web</option>
                                    </select>
                                </div>

                                <!-- Templates Oficial -->
                                <div class="col-6" x-show="channel === 'oficial'" wire:key="select-oficial" x-cloack>
                                    <span class="text-danger">*</span>
                                    <label for="templateOficial">Templates (Oficial)</label>
                                    <select wire:model="templateId"
                                        class="form-control @error('templateId') is-invalid @enderror"
                                        id="templateOficial">
                                        @foreach ($templates as $template)
                                            <option value="{{ $template->id }}">
                                                {{ $template->id . ' - ' . ($template->description ?? 'template') }}
                                            </option>
                                        @endforeach
                                    </select>

                                    @error('templateId')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Templates Web -->
                                <div class="col-6" x-show="channel === 'web'" wire:key="select-web" x-cloack>
                                    <span class="text-danger">*</span>
                                    <label for="templateWeb">Templates (Web)</label>
                                    <select wire:model.blur="templateId"
                                        class="form-control @error('templateId') is-invalid @enderror" id="templateWeb">
                                        <option value="">Selecione um template</option>
                                        @foreach ($templatesEvo as $templateEvo)
                                            <option value="{{ $templateEvo->id }}">
                                                {{ $templateEvo->id . ' - ' . ($templateEvo->description ?? 'template') }}
                                            </option>
                                        @endforeach
                                    </select>

                                    @error('templateId')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row col-12 justify-content-center mt-4">
                            <div class="col-3 d-flex justify-content-center">
                                <button class="btn btn-primary w-100 fs-5 text-center" type="submit" wire:target="save"
                                    wire:loading.disabled>
                                    <span x-show="typeStart == '0'" wire:target="save" wire:loading.remove>
                                        Editar Lembrete
                                    </span>

                                    <span wire:loading wire:target="save">
                                        <x-loading.spinner style="width:30px; display: block !important;" />
                                    </span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
