<div class="row" x-data="{ typeStart: '0' }">
    <div class="col-xl-12 order-xl-1">
        <div class="card">
            <div class="card-header border-0">
                <div class="row align-items-center">
                    <div class="col-8">
                        <h2 class="mb-0">Editar lembrete</h2>
                    </div>
                    <div class="col-4 justify-content-end d-flex">
                        <a class="btn btn-primary" href="{{ route('reminders.index') }}">
                            Voltar
                        </a>
                    </div>
                </div>
            </div>
            <form action="route{{ 'reminders.update' }}" method="POST">
                @csrf
                @method('PUT')

                <div class="card-body">
                    <div class="row col-12">
                        <div class="col-3">
                            <label style="cursor: pointer" for="description">Nome do
                                Lembrete</label>
                            <input class="form-control @error('reminder.description') is-invalid @enderror"
                                id="description" name="description"type="text" value="{{ $reminder->description }}">
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="row">

                            <!-- Seletor de Template -->
                            {{-- <div class="col-3 ">
                                <label for="type">Tipo do Template</label>
                                <select class="form-control" wire:model.live="types" wire:change="loadTemplates()">
                                    @if (is_array($reminders) || is_object($reminders))
                                        @foreach ($reminders as $reminder)
                                            <option value="{{ $reminder->id }}">
                                                {{ $reminder->description }}
                                            </option> --}}
                            {{-- <select class="form-control @error('typeMessage') is-invalid @enderror" name="typeMessage"
                                id="typeMessage" x-model="type">
                                @foreach ($types as $type)
                                <option @if ($loop->index == 0) selected @endif
                                    value="{{ $type->id }}">{{ $type->description }}</option>
                                    @endforeach
                                </select> --}}
                            {{-- @endforeach
                                    @endif
                                </select>
                            </div> --}}
                            <div class="col-3" x-show="" x-cloak>
                                <label style="cursor: pointer" for="startdate">Horas antes do
                                    agendamento</label>

                                <input wire:model="hours_before"
                                    class="form-control @error('hours_before') is-invalid @enderror" name="hours_before"
                                    id="hours_before" type="time">
                                @error('hours_before')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-3">
                                <label style="cursor: pointer" for="days_before">Dias antes do agendamento</label>
                                <input wire:model="days_before"
                                    class="form-control @error('days_before') is-invalid @enderror" name="days_before"
                                    id="days_before" type="number" min="1" max="30" step="1">
                                @error('days_before')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div x-data="{ canal: '' }" class="row">

                                {{-- <!-- Seletor de Canal -->
                            <div class="col-3 ">
                                <label for="canal">Canal</label>
                                <select class="form-control" x-model.live="canal" wire:model="canal"
                                    wire:change="loadTemplates()" @change="$wire.set('templateId', '')">
                                    <option value="" selected>Selecionar</option>
                                    <option value="oficial">Oficial</option>
                                    <option value="web">Web</option>
                                </select>
                            </div>

                            <!-- Templates Oficial -->
                            <div class="col-3" x-show="canal === 'oficial'" x-transition>
                                <label for="templateOficial">Templates (Oficial)</label>
                                <select wire:model="templateId"
                                    class="form-control @error('templateId') is-invalid @enderror" id="templateOficial">
                                    <option value="" disabled selected>Selecionar</option>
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
                            <div class="col-3" x-show="canal === 'web'" x-transition>
                                <label for="templateWeb">Templates (Web)</label>
                                <select wire:model="templateId"
                                    class="form-control @error('templateId') is-invalid @enderror" id="templateWeb">
                                    <option value="" disabled selected>Selecionar</option>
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

                        </div> --}}
                            </div>

                            <div class="row col-12 justify-content-center mt-4">
                                <div class="col-3 d-flex justify-content-center">
                                    <button class="btn btn-primary w-100 fs-5 text-center" wire:click="save"
                                        wire:target="save" wire:loading.disabled>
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
