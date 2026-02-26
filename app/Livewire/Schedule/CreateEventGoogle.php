<?php

namespace App\Livewire\Schedule;

use App\Services\Google\GoogleCalendarService;
use Illuminate\Support\Facades\Validator;
use Livewire\Attributes\On;
use Livewire\Component;
use Illuminate\Validation\Rule;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class CreateEventGoogle extends Component
{
    public $agenda_id;
    public $google_token;

    public $summary;
    public $colorId = "1";

    public $dateDay;
    public $startTime;
    public $endTime;

    public $isAllDay = false;

    public $allDayStart;
    public $allDayEnd;

    public $hasMeetConference = false;
    public $location;
    public $description;
    public $attendees = [];
    public $sendReminder = false;

    public function validateData() {
        $validator = Validator::make([
            'summary' => $this->summary,
            'allDayStart' => $this->allDayStart,
            'allDayEnd' => $this->allDayEnd,
            'dateDay' => $this->dateDay,
            'startTime' => $this->startTime,
            'endTime' => $this->endTime
        ],
        [
            'summary' => 'required',
            'allDayStart' => [Rule::requiredIf($this->isAllDay), 'nullable', 'date'],
            'allDayEnd'   => [
                Rule::requiredIf($this->isAllDay),
                'nullable',
                'date',
                'after_or_equal:allDayStart'
            ],
            'dateDay'     => [Rule::requiredIf(!$this->isAllDay), 'nullable', 'date'],
            'startTime'   => [Rule::requiredIf(!$this->isAllDay), 'nullable', 'date_format:H:i'],
            'endTime'     => [
                Rule::requiredIf(!$this->isAllDay),
                'nullable',
                'date_format:H:i',
                'after:startTime'
            ],
        ],
        [
            'summary.required' => 'O título é obrigatório',
            'allDayStart.required' => 'A data de início é obrigatória',
            'allDayEnd.required' => 'A data de término é obrigatória',
            'allDayEnd.after_or_equal' => 'A data final não pode ser anterior à inicial',
            'dateDay.required' => 'A data é obrigatória',
            'startTime.required' => 'O horário de início é obrigatório',
            'endTime.required' => 'O horário de término é obrigatório',
            'endTime.after' => 'O horário de término deve ser depois do início',
        ]);

        if ($validator->fails()) {
            $errorsFormatted = collect($validator->errors()->toArray())
                                ->map(fn($messages) => $messages[0])
                                ->toArray();

            $this->dispatch('render-error-messages', errors: $errorsFormatted);
            return false;
        }

        return true;
    }

    #[On('updateGoogleAccess')]
    public function handleGoogleAccess($value) {
        $this->agenda_id = $value['agenda_id'];
        $this->google_token = $value['google_token'];

        $this->dispatch('change-schedule-name', $this->agenda_id);
    }

    #[On('changeColorValue')]
    public function changeColorValue($value) {
        if($value) {
            $this->colorId = $value;
        }
    }

    #[On('change-send-reminder-value')]
    public function changeSendReminderValue($value) {
        $this->sendReminder = $value;
    }

    public function mount() {
        $this->setDateVariables();
    }

    public function setDateVariables() {
        $nowDate = now()->format('Y-m-d');
        $this->dateDay = $nowDate;
        $this->allDayStart = $nowDate;
        $this->allDayEnd = $nowDate;

        $nowTime = now()->format('H:i');
        $nowTime30MinutesAdd = now()->addMinutes(30)->format('H:i');
        $this->startTime = $nowTime;
        $this->endTime = $nowTime30MinutesAdd;
    }

    public function resetFields() {
        $this->reset([
            'summary',
            'colorId',
            'dateDay',
            'startTime',
            'endTime',
            'isAllDay',
            'allDayStart',
            'allDayEnd',
            'hasMeetConference',
            'location',
            'description'
        ]);
        $this->setDateVariables();

        $this->dispatch('reset-event-id-and-attendees');
        $this->dispatch('reset-color-select');
    }

    #[On('save-event')]
    public function requestAttendeesFromJSAndCreateEvent() {
        $this->dispatch('show-or-hide-create-schedule-spinner');

        $this->dispatch('get-attendees');
    }

    public function mountDataEvent($eventId) {
        $validate = $this->validateData();

        if(!$validate) {
            $this->dispatch('show-or-hide-create-schedule-spinner');
            return;
        }

        $event = [
            'summary' => $this->summary,
            'location' => $this->location ? $this->location : null,
            'description' => $this->description ? $this->description : null,
            'colorId' => $this->colorId,
        ];

        $date = [];
        if($this->isAllDay) {
            $date = [
                'start' => [
                    'date' => $this->allDayStart
                ],
                'end' => [
                    'date' => $this->allDayEnd
                ]
            ];

            $event = array_merge($event, $date);
        } else {
            $formattedDate = $this->formatDateToRFC3339();

            $date = [
                'start' => [
                    'dateTime' => $formattedDate['start']
                ],
                'end' => [
                    'dateTime' => $formattedDate['end']
                ]
            ];

            $event = array_merge($event, $date);
        }


        if(!empty($this->attendees)) {
            $attendeesFormatted = collect($this->attendees)->map(function ($email) {
                return [
                    'email' => $email,
                ];
            })->values()->all();

            $attendeesEvent = [
                "attendees" => $attendeesFormatted
            ];

            $event = array_merge($event, $attendeesEvent);
        }

        if($this->sendReminder) {
            $reminder = [
                'reminders' => [
                    'useDefault' => false,
                    'overrides' => [
                        [
                            'method' => 'email',
                            'minutes' => 24 * 60
                        ]
                    ]
                ]
            ];

            $event = array_merge($event, $reminder);
        }

        if($this->hasMeetConference) {
            $conference = [
                'conferenceData' => [
                    'createRequest' => [
                        'requestId' => uniqid(),
                        'conferenceSolutionKey' => [
                            'type' => 'hangoutsMeet'
                        ]
                    ]
                ]
            ];

            $event = array_merge($event, $conference);
        }

        try {
            if(!$eventId) {
                (new GoogleCalendarService)->createEventFromSchedule($this->google_token, $this->agenda_id, $event, $this->hasMeetConference);
            }

            if($eventId) {
                (new GoogleCalendarService)->updateEvent($this->google_token, $this->agenda_id, $eventId, $event, $this->hasMeetConference);
                $this->dispatch('close-show-schedule-modal');
            }

            $this->dispatch('show-or-hide-create-schedule-spinner');
            $this->dispatch('close-modal-create-schedule');
            $this->dispatch('reset-events', isToReset: true );
        } catch (\Throwable $th) {
            Log::channel('google-agenda')->warning("Erro ao criar evento na agenda: $this->agenda_id: " . $th->getMessage());
            $this->dispatch('show-or-hide-create-schedule-spinner');
        }
    }

    #[On('set-attendees')]
    public function setAttendees($attendees, $eventId) {
        $eventId = $eventId == '' ? null : $eventId;
        $this->attendees = json_decode($attendees);

        $this->mountDataEvent($eventId);
    }

    public function formatDateToRFC3339() {
        $startDateString = $this->dateDay . ' ' . $this->startTime;
        $endDateString = $this->dateDay . ' ' . $this->endTime;

        $startCarbonDate = Carbon::parse($startDateString);
        $endCarbonDate = Carbon::parse($endDateString);

        $startDateRFC3339 = $startCarbonDate->toW3cString();
        $endDateRFC3339 = $endCarbonDate->toW3cString();

        return [
            "start" => $startDateRFC3339,
            "end" => $endDateRFC3339
        ];
    }

    public function render()
    {
        return view('livewire.schedule.create-event-google');
    }
}
