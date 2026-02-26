<div class="row justify-content-around" >
    <div x-data="{ open: false }" class="row container-fluid justify-content-start col-12 mb-4">
        <!-- Lado esquerdo: Agendas disponíveis -->
        <div class="col-sm-12 col-md-6 col-lg-6">
            <h4 class="mb-3">Agendas disponíveis: </h4>

            <div class="form-group">
                <label class="form-check-label mb-2">
                    <b>Selecione a agenda disponível para utilização:</b>
                </label>
                <div class="form-check">
                    <input class="form-check-input accent-ryko" type="radio" checked @click="open = true" wire:model="selectedCalendar" name="selectedCalendar" value="create" id="calendarCreate">
                    <label class="form-check-label" for="calendarCreate">
                        Criar uma nova agenda
                    </label>
                </div>
                @if ($calendars)
                    @foreach($calendars as $calendar)
                        <div class="form-check">
                            <input class="form-check-input accent-ryko" @click="open = false" type="radio" wire:model="selectedCalendar" name="selectedCalendar" value="{{ $calendar->id }}" id="calendar{{ $calendar->id }}">
                            <label class="form-check-label" for="calendar{{ $calendar->id }}">
                                {{ $calendar->getSummary() }}
                            </label>
                        </div>
                    @endforeach
                @endif
                
            </div>
        </div>

        <div class="col-sm-12 col-md-6 col-lg-6">
            <div class="col-12 mb-2">
                <label for="">Antecedência miníma para marcar  {{ $company->niche->name == 'Automotivo' ? 'um agendamento' : 'uma consulta' }} </label>
                <input class="form-control @error('scheduling_antecedence') is-invalid @enderror" type="number" wire:model="scheduling_antecedence">
            </div>
            <div class="col-12 mb-2">
                <label for="">Antecedência miníma para cancelar  {{ $company->niche->name == 'Automotivo' ? 'um agendamento' : 'uma consulta' }} (minutos) </label>
                <input class="form-control @error('cancelling_antecedence') is-invalid @enderror" type="number" wire:model="cancelling_antecedence">
            </div>
            <div class="col-12 mb-2">
                <label for="">Número máximo de dias disponíveis na agenda (dias) </label>
                <input class="form-control @error('scheduling_max_days') is-invalid @enderror" type="number" wire:model="scheduling_max_days">
            </div>
            <div class="col-12 mb-2">
                <label for="">Tempo de atendimento (minutos) </label>
                <input class="form-control @error('scheduling_duration') is-invalid @enderror" type="number" wire:model="scheduling_duration">
            </div>
        </div>

        <!-- Botões de Alternância -->
        <div class="col-12 mt-3">
            <label x-show="open" for="">Nome da agenda </label>
            <input x-show="open" class="form-control @error('agenda_name') is-invalid @enderror" type="text" wire:model="agenda_name">
        </div>
    </div>


    @foreach ($days as $day)
        <div class="d-flex align-content-center flex-column col-xl-3 col-lg-5 col-sm-12 m-1 p-3 border rounded"
        :class="{{in_array($day['index'], $daysStatus) ? "true" : "false"}} ? ' border-primary' : ''">

            <div class="row">
                <label class="col-5 " for="daysStatus{{$day['index']}}">
                    {{ $day['day'] }}
                </label>
                <label class="custom-toggle">
                    <input type="checkbox" id="daysStatus{{$day['index']}}" wire:model.live='daysStatus' value="{{$day['index']}}">
                    <span class="custom-toggle-slider {{ in_array($day['index'], $daysStatus) ? "custom-toggle-slider-success" : "custom-toggle-slider-danger" }} rounded-circle"></span>
                </label>
            </div>

            <div class="row">
                <div class="col-6">
                    <label for="">De </label>
                    <input class="form-control @error('daysStartTime.'.$day['index']) is-invalid @enderror" type="time" x-bind:disabled='!{{in_array($day['index'], $daysStatus) ? "true" : "false"}}' wire:model="daysStartTime.{{$day['index']}}">
                </div>

                <div class="col-6">
                    <label for="">Até </label>
                    <input class="form-control @error('daysEndTime.'.$day['index']) is-invalid @enderror" type="time" x-bind:disabled='!{{in_array($day['index'], $daysStatus) ? "true" : "false"}}' wire:model="daysEndTime.{{$day['index']}}">
                </div>
            </div>

            @error('daysStartTime.'.$day['index'])
                <div class="alert alert-danger mt-2" role="alert">
                    {{$message}}
                </div>
            @enderror

            @error('daysEndTime.'.$day['index'])
                <div class="alert alert-danger mt-2" role="alert">
                    {{$message}}
                </div>
            @enderror
        </div>
    @endforeach


    <div class="col-12 row justify-content-end">
        <button class="btn btn-primary" wire:click='save' wire:target='save' wire:loading.attr="disabled"> Salvar</button>
    </div>
</div>
