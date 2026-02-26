    <div class="row" x-data="{ typeStart: '0' }">
        <div class="col-xl-12 order-xl-1">
            <div class="card">
                <div class="card-header border-0">
                    <div class="row align-items-center">
                        <div class="col-8">
                            <h2 class="mb-0">Criar lembrete</h2>
                        </div>
                        <div class="col-4 justify-content-end d-flex">
                            <a class="btn btn-primary" href="{{ route('reminders.index') }}">
                                Voltar
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row g-2 gap-3">
                        <div class="col-3">
                            <span class="text-danger">*</span>
                            <label style="cursor: pointer" for="description">Nome lembrete</label>
                            <input wire:model.blur="description"
                                class="form-control @error('description') is-invalid @enderror" name="description"
                                id="description" type="text">
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Seletor de Template -->
                        <div class="col-3">
                            <span class="text-danger">*</span>
                            <label for="type">Tipo do Template</label>
                            <select class="form-control @error('types') is-invalid @enderror"
                                wire:model.live.blur="types" wire:change="loadTemplates()">
                                <option value="" selected>Selecionar</option>
                                <option value="3">Lembrete de Consulta</option>
                                <option value="4">Confirmação de Presença</option>
                            </select>
                            @error('types')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-3" x-show="" x-cloak>

                            <span class="text-danger">*</span>
                            <label style="cursor: pointer" for="startdate">Horas antes do
                                agendamento</label>

                            <input wire:model.blur="hours_before"
                                class="form-control @error('hours_before') is-invalid @enderror" name="hours_before"
                                id="hours_before" type="time">
                            @error('hours_before')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="row">
                            <div class="col-3">
                                <span class="text-danger">*</span>
                                <label style="cursor: pointer" for="days_before">Dias antes do agendamento</label>
                                <input wire:model.blur="days_before"
                                    class="form-control @error('days_before') is-invalid @enderror" name="days_before"
                                    id="days_before" type="text"
                                    oninput="this.value = this.value.replace(/[^0-9]/g, '');" max="30"
                                    step="1">
                                @error('days_before')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div x-data="{ canal: '' }" class="row col-6">

                                <!-- Seletor de Canal -->
                                <div class="col-6">
                                    <span class="text-danger">*</span>
                                    <label for="canal">Canal</label>
                                    <select class="form-control @error('canal') is-invalid @enderror " x-model="canal"
                                        wire:model.live="canal" wire:change="loadTemplates()"
                                        @change="$wire.set('templateId', '')" ">
                                    <option selected>Selecionar</option>
                                    <option value="oficial">Oficial</option>
                                    <option value="web">Web</option>
                                </select>
                                @error('canal')
    <div class="invalid-feedback">{{ $message }}</div>
@enderror
                            </div>

                            <!-- Templates Oficial -->
                            <div class="col-6" x-show="canal === 'oficial'" x-cloack>
                                <span class="text-danger">*</span>
                                <label for="templateOficial">Templates (Oficial)</label>
                                <select wire:model.live="templateId"
                                    class="form-control @error('templateId') is-invalid @enderror" id="templateOficial">
                                    <option selected>Selecionar</option>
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
                                <div class="col-6" x-show="canal === 'web'" x-transition x-cloack>
                                    <label for="templateWeb">Templates (Web)</label>
                                    <select wire:model.live="templateId"
                                        class="form-control @error('templateId') is-invalid @enderror" id="templateWeb">
                                        <option value="" selected>Selecionar</option>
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
                                <button class="btn btn-primary w-100 fs-5 text-center" wire:click="save"
                                    wire:target="save" wire:loading.disabled>
                                    <span x-show="typeStart == '0'" wire:target="save" wire:loading.remove>
                                        Criar Lembrete
                                    </span>

                                    <span wire:loading wire:target="save">
                                        <x-loading.spinner style="width:30px; display: block !important;" />
                                    </span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
