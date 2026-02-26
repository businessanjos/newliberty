<div>
    @if(!$agenda_off)
        <div class="container-fluid mb-4 position-relative p-2 p-md-3" style="min-height: 200px;">
            <div class="col-lg-12 p-0 d-flex gap-4">
                <div class="col-2 p-0">
                    <label for="establishment-select-schedule" class="m-0">Agenda:</label>
                    <select id="establishment-select-schedule" class="form-control" wire:change="changeSchedule($event.target.value)">
                        @if ($user_has_agenda)
                            <option value="user" @selected($user_has_agenda)>{{ auth()->user()->name }}</option>
                        @endif
                        @foreach($establishments as $establishment)
                            <option value="{{ $establishment->id }}" @selected($establishment->id == $establishment_id && !$user_has_agenda)>{{ $establishment->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-2 d-flex justify-content-start align-items-end">
                    <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#createEventGoogleModal" id="button-open-create-modal">
                        <i class="bi bi-plus"></i> Nova tarefa
                    </button>
                </div>
            </div>
            <div id="spinner-schedule" class="spinner-overlay" wire:ignore>
                <div class="spinner-border spinner-schedule-color" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
            </div>

            <div id="calendar-container" class="calendEventar-responsive mt-3" wire:ignore>
                <div id="calendar"></div>
            </div>
        </div>
    @else
        <div class="d-flex flex-column align-items-center justify-content-center">
            <h2>Nenhum usuário ou estabelecimento com uma agenda configurada</h2>
            <a class="btn btn-primary" href="{{ route('user-agenda.setup') }}">Configurar agenda do usuario</a>
        </div>
    @endif

    @include('schedule.schedule-modal')
    @livewire('schedule.create-event-google',
        [
            'agenda_id' => $agenda_id,
            'google_token' => $google_token
        ]
    )

</div>

@push('scripts')
    @vite(['resources/js/schedule.js'])
@endpush
