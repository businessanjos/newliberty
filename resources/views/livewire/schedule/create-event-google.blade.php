<div>
    <div class="modal fade" id="createEventGoogleModal" tabindex="-1" aria-labelledby="createEventGoogleLabel"
        aria-hidden="true" data-bs-keyboard="false" data-bs-backdrop="static" wire:ignore>
        <div class="modal-dialog modal-dialog-scrollable modal-lg">
            <div class="modal-content">
                <form class="overflow-auto">
                    <div class="modal-header">
                        <div>
                            <h1 class="modal-title fs-5" id="createEventGoogleLabel"></h1>
                            <p class="caption-text m-0" id="schedule-name">
                            </p>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                            wire:click="resetFields" id="button-close-create-schedule-modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" id="event-id-input">
                        <div class="row gap-4">
                            <div class="col-lg-12 d-flex flex-column">
                                <label for="summary" class="required">Título</label>
                                <input type="text" class="form-control" id="summary" wire:model="summary">
                                <div class="invalid-feedback" id="summary-error-message"></div>
                            </div>

                            <div class="col-lg-12 d-flex flex-column gap-2">
                                <div class="d-flex gap-2" id="div-date-range">
                                    <div class="w-50">
                                        <label for="date-day" class="required date-day-custom">Dia</label>
                                        <input type="date" id="date-day" class="form-control date-day-custom"
                                            wire:model="dateDay" />
                                            <div class="invalid-feedback" id="date-day-error-message"></div>
                                    </div>

                                    <div class="w-25">
                                        <label for="start-time" class="required">Início</label>
                                        <input type="time" id="start-time" class="form-control time-select"
                                            wire:model="startTime" />
                                        <div class="invalid-feedback" id="start-time-error-message"></div>
                                    </div>

                                    <div class="w-25">
                                        <label for="end-time" class="required">Fim</label>
                                        <input type="time" id="end-time" class="form-control time-select"
                                            wire:model="endTime" />
                                        <div class="invalid-feedback" id="end-time-error-message"></div>
                                    </div>
                                </div>

                                <div class="gap-2 d-none" id="div-all-day">
                                    <div class="w-50">
                                        <label for="date" class="required">Dia</label>
                                        <input type="date" id="all-day-start" class="form-control date-day-custom"
                                            wire:model="allDayStart" />
                                        <div class="invalid-feedback" id="all-day-start-error-message"></div>
                                    </div>

                                    <div class="w-50">
                                        <label for="date" class="required">Dia</label>
                                        <input type="date" id="all-day-end" class="form-control date-day-custom"
                                            wire:model="allDayEnd" />
                                        <div class="invalid-feedback" id="all-day-end-error-message"></div>
                                    </div>
                                </div>

                                <div>
                                    <input type="checkbox" id="is-all-day" name="is-all-day" wire:model="isAllDay" />
                                    <label for="is-all-day">Dia inteiro</label>
                                </div>
                            </div>

                            <div class="col-lg-2">
                                <label for="">Cor evento</label>
                                <div class="btn-group">
                                    <button class="btn btn-secondary btn-sm button-select-color-event" type="button"
                                        id="button-color-select">
                                        <div class="rounded-circle text-white d-flex align-items-center justify-content-center"
                                            id="dot-show-select-color-event" style="width: 1.5rem; height: 1.5rem;">
                                        </div>
                                    </button>
                                    <button type="button"
                                        class="btn btn-sm btn-secondary dropdown-toggle dropdown-toggle-split button-select-color-event"
                                        data-bs-toggle="dropdown" aria-expanded="false">
                                    </button>
                                    <ul class="dropdown-menu" id="dropdown-colors"></ul>
                                </div>
                            </div>

                            <div class="col-lg-12">
                                <input type="checkbox" id="has-meet-conference" name="has-meet-conference"
                                    wire:model="hasMeetConference" />
                                <label for="has-meet-conference">Adicionar videoconferência no Google Meet</label>
                            </div>

                            <div class="col-lg-12">
                                <label for="location">Localização</label>
                                <input type="text" class="form-control" id="location" wire:model="location"
                                    autocomplete="off">
                            </div>

                            <div class="col-lg-12">
                                <p>
                                    <a data-toggle="collapse" href="#attendeesCollapse" role="button"
                                        aria-expanded="false" aria-controls="collapseExample"
                                        class="btn btn-sm btn-primary" id="button-collapse-attendees">
                                        Adicionar participante
                                    </a>
                                </p>
                                <div class="collapse" id="attendeesCollapse">
                                    <div>
                                        <div class="input-group mb-3">
                                            <input type="email" class="form-control"
                                                placeholder="email do participante" id="input-add-attendees">
                                            <div class="input-group-append">
                                                <button id="button-add-attendees" type="button"
                                                    class="btn btn-primary"><i class="bi bi-plus"></i>
                                                    Adicionar</button>
                                            </div>
                                            <div class="invalid-feedback" id="invalid-email-message">

                                            </div>
                                        </div>
                                    </div>
                                    <div class="card card-body flex-row flex-wrap gap-2" id="show-attendees"></div>
                                    <div id="div-send-reminder" class="d-none">
                                        <input type="checkbox" id="send-reminder" name="send-reminder"
                                            wire:model="sendReminder" disabled />
                                        <label for="send-reminder">Enviar lembrete via email para participantes</label>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-12">
                                <label for="description">Descrição</label>
                                <textarea class="form-control" id="description" wire:model="description" rows="3"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <div class="spinner-border spinner-schedule-color d-none" role="status" id="create-schedule-spinner">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <button type="button" class="btn btn-sm btn-warning" data-bs-dismiss="modal"
                            wire:click="resetFields">Fechar</button>
                        <button type="button" class="btn btn-sm btn-primary" id="button-save-event">Salvar evento</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
