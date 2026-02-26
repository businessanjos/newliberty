import { Calendar } from '@fullcalendar/core';
import dayGridPlugin from '@fullcalendar/daygrid';
import timeGridPlugin from '@fullcalendar/timegrid';
import interactionPlugin from '@fullcalendar/interaction';
import ptBrLocale from '@fullcalendar/core/locales/pt-br';
import bootstrap5Plugin from '@fullcalendar/bootstrap5';
import { extend } from 'lodash';

var calendar;
var dates_searched = [];
var scheduleModal;
var toast;
var showModalElements;
var spinner;
var createModalElements;
var attendees = [];
var colors = {
    "1": "#7986cb",
    "2": "#33b679",
    "3": "#8e24aa",
    "4": "#e67c73",
    "5": "#f6c026",
    "6": "#f5511d",
    "7": "#039be5",
    "8": "#616161",
    "9": "#3f51b5",
    "10": "#0b8043",
    "11": "#d60000"
}

function initCalendar() {
    const calendarEl = document.getElementById('calendar');
    showScheduleLoader()

    try {
        if (calendarEl) {
            const isMobile = window.innerWidth < 768;
            const initialView = isMobile ? 'timeGridDay' : 'dayGridMonth';

            calendar = new Calendar(calendarEl, {
                plugins: [ dayGridPlugin, timeGridPlugin, interactionPlugin, bootstrap5Plugin ],
                initialView: initialView,
                themeSystem: 'bootstrap5',
                locale: ptBrLocale,
                showNonCurrentDates: false,
                editable: true,
                eventMaxStack: isMobile ? 1 : 2,
                nowIndicator: true,
                dayMaxEventRows: true,
                expandRows: !isMobile,
                views: {
                    dayGrid: {
                        navLinks: true,
                        navLinkDayClick: (info) => {
                            calendar.changeView('timeGridDay', info)
                        }
                    },
                    week: {
                        navLinks: true,
                        navLinkDayClick: (info) => {
                            calendar.changeView('timeGridDay', info)
                        }
                    }
                },
                customButtons: {
                    monthButton: {
                        icon: "bi bi-calendar2",
                        click: renderMonthInput
                    }
                },
                headerToolbar: isMobile ? {
                    left: 'prev,next',
                    right: 'title',
                } : {
                    left: 'prev,next monthButton',
                    center: 'title',
                    right: 'today dayGridMonth,timeGridWeek,timeGridDay',
                },
                eventTimeFormat: {
                    hour: "numeric",
                    minute: "2-digit",
                    meridiem: "short",
                },
                slotLabelFormat: {
                    hour: 'numeric',
                    minute: '2-digit',
                    omitZeroMinute: false,
                },
                eventClick: (info) => {
                    getEventClick(info.event)
                },
                datesSet: (info) => {
                    try {
                        let existDataInArray = checkIfADateHasAlreadyBeenSearched(info.start)
                        if(!existDataInArray) {
                            showScheduleLoader()
                            getEventsInGoogle(info.startStr, info.endStr)
                        }
                    } catch (error) {
                        console.log(error);
                    }
                }
            });

            calendar.render();

            const button = document.getElementsByClassName('fc-monthButton-button')[0];
            if (button) {
                button.click();
            }
        }
    } catch (error) {
        console.log("error: ", error)
    }
}

function getEventClick(info) {
    const { extendedProps: props, start, end, allDay } = info;
    const { googleEventId, title, dateText, creator, creatorRounded, isMyEvent, hour, calendarLink } = showModalElements;

    googleEventId.value = props.id;
    title.innerHTML = props.title;
    dateText.innerHTML = formatDateAllDayToScheduleModal(start);
    creator.innerHTML = props.creator;
    creatorRounded.innerHTML = props.creator.charAt(0).toUpperCase();
    isMyEvent.innerHTML = props.isMyEvent ? 'Este evento é seu' : 'Você é um participante';
    hour.innerHTML = allDay ? 'Dia inteiro' : formatHourRangeToScheduleModal(start, end);

    calendarLink.href = props.eventLink;
    calendarLink.target = '_blank';
    calendarLink.textContent = 'Link do evento';

    toggleField(showModalElements.location, props.location);
    toggleField(showModalElements.description, props.description);
    toggleField(showModalElements.attendees, props.attendees, getEmailAttendesToRender);

    if(props.location) {
        showModalElements.location.el.href = `http://maps.google.com/?q=${props.location}`;
        showModalElements.location.el.target = '_blank';
    }

    if (props.meetLink) {
        showModalElements.meet.el.href = `https://${props.meetLink}`;
        showModalElements.meet.el.target = '_blank';
        showModalElements.meet.span.classList.remove('d-none');

        showModalElements.meet.copyBtn.onclick = () => copyMeetLink(props.meetLink);
    } else {
        showModalElements.meet.span.classList.add('d-none');
    }

    showModalElements.buttonOpenEditEvent.onclick = () => openEditEvent(info.extendedProps);

    scheduleModal.show();

    if (window.innerWidth < 768) {
        setTimeout(() => {
            const modal = document.getElementById('scheduleModal');
            if (modal) {
                modal.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        }, 300);
    }
}

function toggleField(fieldObj, value, formatter = (v) => v) {
    if (value) {
        fieldObj.el.innerHTML = formatter(value);
        fieldObj.span.classList.remove('d-none');
    } else {
        fieldObj.span.classList.add('d-none');
    }
}

function getEventsInGoogle(startDate, endDate, isToReset = false) {
    Livewire.dispatch('get-events-in-google', { startDate: startDate, endDate: endDate, isToReset: isToReset });
}

window.addEventListener('render-events', (events) => {
    const formattedEvents = events.detail.events;

    try {
        if (calendar) {
            calendar.removeAllEvents();
            calendar.addEventSource(formattedEvents);
            calendar.render();
        }
    } catch (error) {
        console.log(error)
    } finally {
        hideScheduleLoader()
    }
});

window.addEventListener('reset-events', (event) => {
    try {
        showScheduleLoader()
        dates_searched = [];
        let { start, end } = getInitialAndEndDateFromDate(calendar.getDate())
        checkIfADateHasAlreadyBeenSearched(calendar.getDate())
        getEventsInGoogle(start, end, event.detail.isToReset);
    } catch (error) {
        hideScheduleLoader()
    }
});

function checkIfADateHasAlreadyBeenSearched(date) {
    let year = date.getFullYear();
    let month = date.getMonth() + 1;
    const formattedDate = `${month}/${year}`;

    const dateExistInArray = dates_searched.includes(formattedDate);

    if(!dateExistInArray) {
        dates_searched.push(formattedDate)
        return false;
    }

    if(dateExistInArray) {
        return true;
    }
}

function showScheduleLoader() {
    if (spinner) {
        spinner.classList.add('active');
    }
}

function hideScheduleLoader() {
    if (spinner) {
        spinner.classList.remove('active');
    }
}

function renderMonthInput() {
    const existInput = document.getElementById('input-schedule-month');
    if(!existInput) {
        const parentDiv = document.getElementsByClassName('fc-toolbar-chunk')[0];
        parentDiv.style.display = 'flex';
        const button = document.getElementsByClassName('fc-monthButton-button')[0];
        button.id = 'button-schedule-month'
        const div = document.createElement('div');
        div.id = 'div-month';

        const actualDateFormatted = formatDateToMonthInput(new Date());

        const input = document.createElement('input');
        input.type = 'month';
        input.id = 'input-schedule-month';
        input.min = "2025-12";
        input.value = actualDateFormatted;
        input.classList.add('full-calendar-select-date');

        button.addEventListener('click', () => {
            input.showPicker();
        })

        input.addEventListener('change', (event) => {
            changeMonthScheduleInput(event.target.value)
        })
        parentDiv.insertBefore(input, button);

        return;
    }
}

function initItemsShowEventModal() {
    showModalElements = {
        googleEventId: document.getElementById('modal-schedule-google-event-id'),
        title: document.getElementById('modal-schedule-title'),
        dateText: document.getElementById('modal-schedule-date'),
        creator: document.getElementById('modal-schedule-creator'),
        creatorRounded: document.getElementById('modal-schedule-creator-rounded'),
        isMyEvent: document.getElementById('modal-schedule-is-my-event'),
        hour: document.getElementById('modal-schedule-hour'),
        calendarLink: document.getElementById('modal-schedule-calendar-link'),
        buttonDeleteEvent: document.getElementById('button-delete-event'),
        spinnerDeleteEvent: document.getElementById('spinner-delete-event'),
        buttonCloseShowEventModal: document.getElementById('button-close-show-event-modal'),
        buttonOpenEditEvent: document.getElementById('button-open-edit-event'),
        location: {
            el: document.getElementById('modal-schedule-location'),
            span: document.getElementById('span-location')
        },
        meet: {
            el: document.getElementById('modal-schedule-meet-link'),
            span: document.getElementById('span-meet-link'),
            copyBtn: document.getElementById('copy-meet-link')
        },
        description: {
            el: document.getElementById('modal-schedule-description'),
            span: document.getElementById('span-description')
        },
        attendees: {
            el: document.getElementById('modal-schedule-attendees'),
            span: document.getElementById('span-attendees')
        }
    };

    addEventInButtonDeleteEvent();
    // addEventInButtonOpenEditEvent();
}

function initSpinner() {
    spinner = document.getElementById('spinner-schedule');
}

function changeMonthScheduleInput(value) {
    calendar.changeView('dayGridMonth', value)
}

function formatDateToMonthInput(date) {
    const month = date.getMonth() + 1;
    const monthFormatted = month.length > 1 ? month : `0${month}`;
    const year = date.getFullYear();

    const formattedDate = `${year}-${monthFormatted}`;

    return formattedDate;
}

function initScheduleModal() {
    let modal = document.getElementById('scheduleModal');
    scheduleModal = new bootstrap.Modal(modal);
}

function initToast() {
    toast = Swal.mixin({
        toast: true,
        position: 'bottom-end',
        showConfirmButton: false,
        timer: 3500,
        timerProgressBar: true,
        iconColor: 'white',
        customClass: {
            popup: 'colored-toast',
        },
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    });
}

function formatDateAllDayToScheduleModal(dateStr) {
    const date = new Date(dateStr);

    let options = {
        weekday: "long",
        year: "numeric",
        month: "long",
        day: "numeric",
    };

    return date.toLocaleDateString("pt-BR", options);
}

function formatHourRangeToScheduleModal(start, end) {
    const startDate = new Date(start);
    const endDate = new Date(end);

    const options = {
        hour: '2-digit',
        minute: '2-digit'
    }

    const formattedHourStart = startDate.toLocaleTimeString('pt-BR', options);
    const formattedHourEnd = endDate.toLocaleTimeString('pt-BR', options);
    const formatedHour = `${formattedHourStart} - ${formattedHourEnd}`

    return formatedHour;
}

function copyMeetLink(link) {
    try {
        navigator.clipboard.writeText(link)

        toast.fire({
            icon: 'success',
            title: 'Link copiado!',
        });
    } catch (error) {
        console.log(error)
    }
}

function getEmailAttendesToRender(arrayEmailAttendes) {
    const emails = arrayEmailAttendes.join(', ');

    return emails
}

function getInitialAndEndDateFromDate(date) {
    const year = date.getFullYear();
    const month = date.getMonth();

    const format = (data) => data.toISOString().split('.')[0] + "-03:00";

    const start = new Date(year, month, 1, 0, 0, 0);
    const end = new Date(year, month + 1, 0, 0, 0, 0);

    return {
        start: format(start),
        end: format(end)
    };
}

// Métodos para o modal de criação

function initItemsCreateEventModal() {
    createModalElements = {
        dotColor: document.getElementById('dot-show-select-color-event'),
        isAllDayCheckbox: document.getElementById('is-all-day'),
        divAllDay: document.getElementById('div-all-day'),
        divDateRange: document.getElementById('div-date-range'),
        inputAddAttendees: document.getElementById('input-add-attendees'),
        buttonAddAttendees: document.getElementById('button-add-attendees'),
        errorMessageEmail: document.getElementById('invalid-email-message'),
        divShowAttendees: document.getElementById('show-attendees'),
        sendReminderInput: document.getElementById('send-reminder'),
        sendReminderDiv: document.getElementById('div-send-reminder'),
        buttonCloseModal: document.getElementById('button-close-create-schedule-modal'),
        buttonCollapseAttendees: document.getElementById('button-collapse-attendees'),
        createScheduleSpinner: document.getElementById('create-schedule-spinner'),
        buttonSaveEvent: document.getElementById('button-save-event'),
        inputEventId: document.getElementById('event-id-input'),
        buttonOpenCreateModal: document.getElementById('button-open-create-modal'),
        titleModal: document.getElementById('createEventGoogleLabel'),
        errorMessages: {
            summary: document.getElementById('summary-error-message'),
            dateDay: document.getElementById('date-day-error-message'),
            startTime: document.getElementById('start-time-error-message'),
            endTime: document.getElementById('end-time-error-message'),
            allDayStart: document.getElementById('all-day-start-error-message'),
            allDayEnd: document.getElementById('all-day-end-error-message'),
        },
        inputs: {
            summary: document.getElementById('summary'),
            dateDay: document.getElementById('date-day'),
            startTime: document.getElementById('start-time'),
            endTime: document.getElementById('end-time'),
            allDayStart: document.getElementById('all-day-start'),
            allDayEnd: document.getElementById('all-day-end'),
            isAllDay: document.getElementById('is-all-day'),
            hasMeetConference: document.getElementById('has-meet-conference'),
            location: document.getElementById('location'),
            description: document.getElementById('description'),
        }
    }

    addEventInIsAllDayEvent();
    addEventInButtonAddAttendees();
    addEventInButtonSaveEvent();
    addEventInButtonOpenCreateModal();
}

function generateColorSelectorInCreateEvent() {
    const ul = document.getElementById('dropdown-colors');

    Object.keys(colors).forEach(key => {
        const color = colors[key];

        let newChild = document.createElement('li');
        newChild.dataset.value = key;
        newChild.classList.add("color-selector-event");
        newChild.onclick = () => changeColorValue(key, color);

        let newDot = createModalElements.dotColor.cloneNode(true);
        newDot.style.backgroundColor = color;
        newChild.append(newDot);

        ul.appendChild(newChild);
    });
}

function changeColorValue(value, hexColor) {
    Livewire.dispatch('changeColorValue', {value});

    createModalElements.dotColor.style.backgroundColor = hexColor;
}

function resetColorSelect() {
    createModalElements.dotColor.style.backgroundColor = '#7986cb';
}

function resetEventIdAndAttendees() {
    createModalElements.inputEventId.value = '';

    cleanCreateModal();
}

function addEventInIsAllDayEvent() {
    createModalElements.isAllDayCheckbox.addEventListener('change', getChangeIsAllDayCheckbox);
}

function addEventInButtonAddAttendees() {
    createModalElements.buttonAddAttendees.addEventListener('click', addAttendees);
}

function addEventInButtonSaveEvent() {
    createModalElements.buttonSaveEvent.addEventListener('click', handleSaveEvent);
}

function addEventInButtonOpenCreateModal() {
    createModalElements.buttonOpenCreateModal.addEventListener('click', () => {
        createModalElements.inputEventId.value = null;

        createModalElements.titleModal.innerHTML = 'Criar novo evento';
    })
}

function addAttendees() {
    let email = createModalElements.inputAddAttendees.value;
    let isEmailValid = createModalElements.inputAddAttendees.checkValidity();
    let emailExist = attendees.includes(email)

    if(!isEmailValid) {
        showOrHideEmailErrorMessage(true, 'Adicione um email válido');
        return;
    };

    if(emailExist) {
        showOrHideEmailErrorMessage(true, 'Email já adicionado');
        return;
    }

    attendees.push(email);
    showOrHideEmailErrorMessage(false);
    createModalElements.inputAddAttendees.value = '';

    renderAttendeInList(email)

    let arrayAttendeesIsEmpty = attendees.length == 0;

    enableOrDisableSendReminderInput(arrayAttendeesIsEmpty)
}

function handleSaveEvent() {
    Livewire.dispatch('save-event')
}

function renderAttendeInList(email) {
    const badgeHTML = getBadgeAttendees(email);

    createModalElements.divShowAttendees.insertAdjacentHTML('beforeend', badgeHTML);
}

function getChangeIsAllDayCheckbox() {
    let isAllDay = createModalElements.isAllDayCheckbox.checked;

    changeDateTypeDivs(isAllDay);
}

function changeDateTypeDivs(value) {
    if(value) {
        createModalElements.divAllDay.classList.replace('d-none', 'd-flex');
        createModalElements.divDateRange.classList.replace('d-flex', 'd-none');
    }

    if(!value) {
        createModalElements.divAllDay.classList.replace('d-flex', 'd-none');
        createModalElements.divDateRange.classList.replace('d-none', 'd-flex');
    }
}

function showOrHideEmailErrorMessage(showMessage, message) {
    if(showMessage) {
        createModalElements.errorMessageEmail.style.display = 'flex';
        createModalElements.errorMessageEmail.innerHTML = message
    }

    if(!showMessage) {
        createModalElements.errorMessageEmail.style.display = 'none';
    }
}

function getBadgeAttendees(email) {
    return `
        <div
            class="badge bg-primary border-primary p-2 d-flex align-items-center"
            style="font-size: 0.85rem;"
            data-email=${email}
        >
            ${email}
            <button
                type="button"
                class="btn-close btn-close-white ms-2"
                style="font-size: 0.6rem; cursor: pointer;"
                onclick="removeAttendee('${email}')"
            ></button>
        </div>
    `;
}

function removeAttendee(email) {
    let newArray = attendees.filter(emailArray => emailArray !== email)
    attendees = newArray;

    removeBadge(email)

    let arrayAttendeesIsEmpty = attendees.length == 0;
    enableOrDisableSendReminderInput(arrayAttendeesIsEmpty);
}

function removeBadge(email) {
    const badge = document.querySelector(`[data-email="${email}"]`);

    badge.remove();
}

function enableOrDisableSendReminderInput(isToDisable) {
    if(isToDisable) {
        createModalElements.sendReminderInput.disabled = true;
        createModalElements.sendReminderInput.checked = false;
        createModalElements.sendReminderDiv.classList.add('d-none');
    }

    if(!isToDisable) {
        createModalElements.sendReminderInput.disabled = false;
        createModalElements.sendReminderDiv.classList.remove('d-none');
    }

    let value = createModalElements.sendReminderInput.checked;

    Livewire.dispatch('change-send-reminder-value', { value });
}

function renderErrorMessages(value) {
    const errors = value.errors;

    Object.values(createModalElements.errorMessages).forEach(el => {
        if (el) el.innerText = '';
    });

    for (const key in errors) {
        if (errors.hasOwnProperty(key)) {
            const errorElement = createModalElements.errorMessages[key];

            if (errorElement) {
                errorElement.innerText = errors[key];

                errorElement.style.display = 'block';
            } else {
                console.warn(`Elemento de erro para o campo "${key}" não foi mapeado no init.`);
            }
        }
    }
}

function getAttendees() {
    let eventId = createModalElements.inputEventId.value;
    Livewire.dispatch('set-attendees', { attendees: JSON.stringify(attendees), eventId: eventId });
}

function changeScheduleName(agendaId) {
    let scheduleDiv = document.getElementById('schedule-name');
    scheduleDiv.innerHTML = `Agenda Google: ${agendaId[0]}`
}

function closeAndCleanModalCreateSchedule() {
    createModalElements.buttonCloseModal.click();

    cleanCreateModal();
}

function cleanCreateModal() {
    Object.values(createModalElements.errorMessages).forEach(el => {
        if (el) el.innerText = '';
    });

    Object.values(createModalElements.inputs).forEach(el => {
        if (el) {
            el.value = '';
            el.checked = false;
        };
    });

    createModalElements.divShowAttendees.innerHTML = '';

    if (createModalElements.buttonCollapseAttendees.getAttribute('aria-expanded') === 'true') {
        createModalElements.buttonCollapseAttendees.click();
    }

    attendees = [];
}

function showOrHideCreateScheduleSpinner() {
    if (createModalElements.createScheduleSpinner) {
        createModalElements.createScheduleSpinner.classList.toggle('d-none');
    }
}

function getInfoToDeleteEvent() {
    let eventId = document.getElementById('modal-schedule-google-event-id').value;

    Swal.fire({
        title: "Deseja realmente deletar este evento?",
        showCancelButton: true,
        confirmButtonText: "Deletar",
        cancelButtonText: "Cancelar",
        confirmButtonColor: '#d33',
    }).then((result) => {
        if (result.isConfirmed) {
            showOrHideDeleteEventSpinner();
            Livewire.dispatch('delete-event', { eventId });
        }
    });
}

function addEventInButtonDeleteEvent() {
    showModalElements.buttonDeleteEvent.addEventListener('click', getInfoToDeleteEvent);
}

// function addEventInButtonOpenEditEvent() {
//     showModalElements.buttonOpenEditEvent.addEventListener('click', openEditEvent)
// }

function openEditEvent(event) {
    const setAndTrigger = (el, value) => {
        if (!el) return;
        el.value = value;
        el.dispatchEvent(new Event('input', { bubbles: true }));
    };

    const setCheckAndTrigger = (el, value) => {
        if (!el) return;
        el.checked = !!value;
        el.dispatchEvent(new Event('change', { bubbles: true }));
    };

    createModalElements.titleModal.innerHTML = 'Editar evento';

    setAndTrigger(createModalElements.inputEventId, event.id);
    setAndTrigger(createModalElements.inputs.summary, event.title);
    setAndTrigger(createModalElements.inputs.location, event.location);
    setAndTrigger(createModalElements.inputs.description, event.description);

    const isAllDay = !!event.isAllDay;
    setCheckAndTrigger(createModalElements.inputs.isAllDay, isAllDay);
    changeDateTypeDivs(isAllDay);

    if (isAllDay) {
        setAndTrigger(createModalElements.inputs.allDayStart, event.start);
        setAndTrigger(createModalElements.inputs.allDayEnd, event.end);

        setAndTrigger(createModalElements.inputs.startTime, '');
        setAndTrigger(createModalElements.inputs.endTime, '');
        setAndTrigger(createModalElements.inputs.dateDay, '');
    } else {
        const { date, endTime, startTime } = formatDateTimeEvent(event.start, event.end);
        setAndTrigger(createModalElements.inputs.startTime, startTime);
        setAndTrigger(createModalElements.inputs.endTime, endTime);
        setAndTrigger(createModalElements.inputs.dateDay, date);

        setAndTrigger(createModalElements.inputs.allDayStart, '');
        setAndTrigger(createModalElements.inputs.allDayEnd, '');
    }

    setCheckAndTrigger(createModalElements.inputs.hasMeetConference, event.meetLink);

    if (event.attendees) {
        attendees = event.attendees;

        event.attendees.forEach((email) => {
            renderAttendeInList(email);
        });
        createModalElements.buttonCollapseAttendees.click();
    }

    changeColorValue(event.colorId, event.hexColor);

    let modalElement = document.getElementById('createEventGoogleModal');
    let modalInstance = bootstrap.Modal.getOrCreateInstance(modalElement);
    modalInstance.show();
}

function formatDateTimeEvent(startStr, endStr) {
  const date = startStr.split('T')[0];

  const startTime = startStr.split('T')[1].substring(0, 5);
  const endTime = endStr.split('T')[1].substring(0, 5);

  return {
    date: date,
    startTime: startTime,
    endTime: endTime
  };
}

function showOrHideDeleteEventSpinner() {
    if (showModalElements.spinnerDeleteEvent) {
        showModalElements.spinnerDeleteEvent.classList.toggle('d-none');
    }
}

function closeShowScheduleModal() {
    showModalElements.buttonCloseShowEventModal.click();
}

window.removeAttendee = removeAttendee;
window.addEventListener('DOMContentLoaded', initSpinner);
window.addEventListener('DOMContentLoaded', initScheduleModal);
window.addEventListener('DOMContentLoaded', initToast);
window.addEventListener('DOMContentLoaded', initItemsShowEventModal);
window.addEventListener('DOMContentLoaded', initCalendar);
window.addEventListener('DOMContentLoaded', initItemsCreateEventModal);
window.addEventListener('DOMContentLoaded', generateColorSelectorInCreateEvent);

Livewire.on('reset-color-select', resetColorSelect);
Livewire.on('reset-event-id-and-attendees', resetEventIdAndAttendees);
Livewire.on('hide-spinner', hideScheduleLoader);
Livewire.on('render-error-messages', renderErrorMessages);
Livewire.on('get-attendees', getAttendees);
Livewire.on('change-schedule-name', changeScheduleName);
Livewire.on('close-modal-create-schedule', closeAndCleanModalCreateSchedule);
Livewire.on('show-or-hide-create-schedule-spinner', showOrHideCreateScheduleSpinner)
Livewire.on('show-or-hide-delete-event-spinner', showOrHideDeleteEventSpinner)
Livewire.on('close-show-schedule-modal', closeShowScheduleModal)
