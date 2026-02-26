<div class="container-fluid mt-4" wire:poll.15s>

    <!-- Mensagem de sucesso reativa -->
    <div x-data="{ show: false, message: '' }"
         x-on:success.window="show = true; message = $event.detail.message; setTimeout(() => show = false, 3000)">
        <div x-show="show" class="alert alert-success w-100" style="display:none">
            <strong x-text="message"></strong>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-12">
            <h1 class="page-title fw-semibold fs-18 mb-0"> Horários de envio</h1>
        </div>
        <div class="col-12 ">
            <p>
                Defina, por dia, o período permitido para disparos. Desative dias sem envio.
            </p>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered mt-4 align-middle">
            <tbody>
                @foreach ($days as $day)
                <tr class="{{ in_array($day['index'], $daysStatus) ? '' : '' }}">
                    <td style="width: 100%;">
                        <div class="d-flex align-items-center justify-content-between">
                            <!-- Checkbox + Dia -->
                            <div class="d-flex align-items-center">
                                <label class="custom-toggle m-0">
                                    <input type="checkbox" id="daysStatus{{$day['index']}}" 
                                           wire:model.live="daysStatus"
                                           value="{{$day['index']}}">
                                    <span
                                        class="custom-toggle-slider {{ in_array($day['index'], $daysStatus) ? 'custom-toggle-slider-success-follow' : 'custom-toggle-slider-danger-follow' }} rounded-circle"></span>
                                </label>
                                <strong class="ml-2">{{ $day['day'] }}</strong>
                            </div>

                            <!-- Inputs de Horário -->
                            <div class="d-flex align-items-center">
                                <span class="me-2">De</span>
                                <input
                                    class="ml-2 form-control me-3 @error('daysStartTime.'.$day['index']) is-invalid @enderror"
                                    type="time" style="max-width: 140px;"
                                    @disabled(!in_array($day['index'], $daysStatus))
                                    wire:model="daysStartTime.{{$day['index']}}">

                                <span class="me-2 ml-3">Até</span>
                                <input
                                    class="mr-2 ml-2 form-control @error('daysEndTime.'.$day['index']) is-invalid @enderror"
                                    type="time" style="max-width: 140px;"
                                    @disabled(!in_array($day['index'], $daysStatus))
                                    wire:model="daysEndTime.{{$day['index']}}">

                                <!-- Erros -->
                                <div class="ms-3">
                                    @error('daysStartTime.'.$day['index'])
                                    <div class="alert alert-danger mt-2" role="alert">{{$message}}</div>
                                    @enderror
                                    @error('daysEndTime.'.$day['index'])
                                    <div class="alert alert-danger mt-2" role="alert">{{$message}}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="d-flex justify-content-end">
        <button class="btn btn-primary" wire:click="save"> Salvar</button>
    </div>
</div>
