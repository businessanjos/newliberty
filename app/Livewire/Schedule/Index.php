<?php

namespace App\Livewire\Schedule;

use App\Models\Company;
use App\Models\Establishment;
use App\Models\EstablishmentAgenda;
use App\Models\UserAgenda;
use App\Services\Google\GoogleCalendarService;
use Carbon\Carbon;
use Livewire\Attributes\On;
use Livewire\Component;

class Index extends Component
{
    public $user_has_agenda = false;
    public $events = [];
    public $google_token;
    public $type_agenda;
    public $agenda_id;
    public $establishments;
    public $establishment_id;
    public $agenda_off = false;

    public function mount() {
        $this->establishments = Establishment::where('company_id', session('company_id'))->with('agenda')->get();
        $this->establishment_id = $this->establishments[0]->id;
        $this->getInfoAccess();
    }

    #[On('get-events-in-google')]
    public function getEventsInGoogle($startDate, $endDate, $isToReset = false) {
        try {
            if($this->google_token) {
                if($isToReset) {
                    $this->events = [];
                }
                $eventsGoogle = (new GoogleCalendarService)->getEvents(
                    $this->google_token,
                    $this->agenda_id,
                    $startDate,
                    $endDate
                );

                $formattedEvents = collect($eventsGoogle)->map(function ($event) {
                    $colorId = $event->getColorId();
                    $hexColor = $this->getGoogleColorHex($colorId);
                    $isAllDay = !!$event->getStart()->getDate();

                    return [
                        'title'           => $event->getSummary() ?? 'Sem Título',
                        'start'           => $event->getStart()->getDateTime() ?? $event->getStart()->getDate(),
                        'end'             => $event->getEnd()->getDateTime() ?? $event->getEnd()->getDate(),
                        'id'              => $event->getId(),
                        'backgroundColor' => $hexColor,
                        'borderColor'     => $hexColor,
                        'extendedProps'   => [
                            'title'           => $event->getSummary() ?? 'Sem Título',
                            'start'           => $event->getStart()->getDateTime() ?? $event->getStart()->getDate(),
                            'end'             => $event->getEnd()->getDateTime() ?? $event->getEnd()->getDate(),
                            'id'              => $event->getId(),
                            'description'  => $event->getDescription(),
                            'location'     => $event->getLocation(),
                            'attendees'    => $event->getAttendees()
                                                ? collect($event->getAttendees())->map(fn($attendee) => $attendee->getEmail())->toArray()
                                                : null,
                            'eventLink'    => $event->getHtmlLink(),
                            'meetLink'     => $event->getConferenceData()
                                                ? "meet.google.com/" . $event->getConferenceData()->getConferenceId()
                                                : null,
                            'creator'      => $event->getCreator() ? $event->getCreator()->getEmail() : null,
                            'isMyEvent'         => $event->getCreator() ? (bool)$event->getCreator()->getSelf() : false,
                            'userBirthday' => ($event->getBirthdayProperties() && $event->getBirthdayProperties()->getType() == 'self'),
                            'colorId' => $colorId,
                            'hexColor' => $hexColor,
                            'reminder' => $event->getReminders() && $event->getReminders()->getOverrides()
                                    ? collect($event->getReminders()->getOverrides())->contains(fn($reminder) => $reminder->getMethod() === 'email')
                                    : false,
                            'isAllDay' => $isAllDay,
                        ]
                    ];
                })->toArray();

                $this->events = array_merge($this->events, $formattedEvents);

                $this->dispatch('render-events', events: $this->events);
            }
        } catch (\Throwable $th) {
            $this->dispatch('swal:toast', [
                'title' => 'Erro ao buscar eventos',
                'icon'  => 'error',
            ]);
            $this->dispatch('hide-spinner');
        }
    }

    private function getGoogleColorHex($colorId) {
        $colors = [
            "1"  => "#7986cb",
            "2"  => "#33b679",
            "3"  => "#8e24aa",
            "4"  => "#e67c73",
            "5"  => "#f6c026",
            "6"  => "#f5511d",
            "7"  => "#039be5",
            "8"  => "#616161",
            "9"  => "#3f51b5",
            "10" => "#0b8043",
            "11" => "#d60000",
        ];

        return $colors[$colorId] ?? "#039be5";
    }

    public function getInfoAccess() {
        if(!$this->google_token) {
            $userAccess = $this->getAuthUserInfoAccess();

            if(!$userAccess) {
                $this->getInitialEstablishmentInfoAccess();
            }

            $this->dispatch('change-schedule-name', $this->agenda_id);
        }
    }

    public function getAuthUserInfoAccess($isReset = false) {
        $user_google_token = auth()->user()->google_token;
        $userAgenda = UserAgenda::select('google_id')->where('user_id', auth()->user()->id)->first();

        if($user_google_token && $userAgenda) {
            $this->google_token = $user_google_token;
            $this->agenda_id = $userAgenda->google_id;
            $this->user_has_agenda = true;
            if($isReset) {
                $this->dispatch('reset-events');
            }
            return true;
        }

        return false;
    }

    public function getInitialEstablishmentInfoAccess($isReset = false) {
        $companyGoogleToken = Company::where('id', session('company_id'))->select('google_token')->first()->google_token;

        $agendaEstablishmentGoogleId = EstablishmentAgenda::where('establishment_id', $this->establishment_id)->select('google_id')->first()->google_id;

        if($agendaEstablishmentGoogleId && $companyGoogleToken) {
            $this->google_token = $companyGoogleToken;
            $this->agenda_id = $agendaEstablishmentGoogleId;
        }

        if(!$this->agenda_id && !$this->google_token) {
            $this->agenda_off = true;
        }

        if($isReset) {
            $this->dispatch('reset-events');
        }
    }

    public function changeSchedule($value) {
        $this->events = [];

        if($value != 'user') {
            $this->getInitialEstablishmentInfoAccess(true);
        }

        if($value == 'user') {
            $this->getAuthUserInfoAccess(true);
        }

        $this->dispatch('updateGoogleAccess', [
            'google_token' => $this->google_token,
            'agenda_id' => $this->agenda_id
        ]);
    }

    #[On('delete-event')]
    public function deleteEvent($eventId) {
        (new GoogleCalendarService)->deleteEvent($this->google_token, $this->agenda_id, $eventId);

        $this->dispatch('show-or-hide-delete-event-spinner');
        $this->dispatch('close-show-schedule-modal');
        $this->dispatch('reset-events', isToReset: true);
    }

    public function render()
    {
        return view('livewire.schedule.index');
    }
}
