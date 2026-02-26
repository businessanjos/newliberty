<?php

namespace App\Services\Google;

use App\Models\Company;
use App\Models\User;
use Google\Client;
use Google\Service\Calendar;
use Google\Service\Calendar\Calendar as CalendarModel;
use Google\Service\Exception as GoogleException;

class GoogleCalendarService
{
    public function getClient($company)
    {
        $client = new Client();
        if($company->type_google == 1){
            $client->setAuthConfig(storage_path('app/credentials.json'));
        }else if($company->type_google == 2){
            $client->setAuthConfig(storage_path('app/credentials_dev.json'));
        }
        $client->addScope('https://www.googleapis.com/auth/calendar');
        $client->setAccessType('offline');
        $client->setPrompt('consent');
        $client->setRedirectUri(env('GOOGLE_REDIRECT_URI'));

        return $client;
    }

    public function userGetClient()
    {
        $client = new Client();
        $client->setAuthConfig(storage_path('app/credentials.json'));

        $client->addScope('https://www.googleapis.com/auth/calendar');
        $client->setAccessType('offline');
        $client->setPrompt('consent');
        $client->setRedirectUri(env('GOOGLE_REDIRECT_URI'));

        return $client;
    }

    public function refreshToken($refreshToken)
    {
        if (auth()->user()->hasRole('staff')) {
            $client = $this->userGetClient();
        }
        else {
            $company = Company::where('google_token', $refreshToken)->first();
            $client = $this->getClient($company);
        }

        $client->refreshToken($refreshToken);

        return $client->getAccessToken();
    }

    public function validateToken($client)
    {
        //TODO fazer a validação
    }

    public function getCalendarService($accessToken)
    {
        $company = Company::where('google_token', $accessToken)->first();
        $user = User::where('google_token', $accessToken)->first();
        if ($user) {
            $client = $this->userGetClient();
        }
        if ($company) {
            $client = $this->getClient($company);
        }
        if ($accessToken) {
            $client->setAccessToken($accessToken);
        }

        return new Calendar($client);
    }

    public function createCalendar($accessToken, $nameCalendar)
    {
        $calendarService = $this->getCalendarService($accessToken);
        $calendar = new CalendarModel();
        $calendar->setSummary($nameCalendar);
        $calendar->setTimeZone('America/Sao_Paulo');
        return $calendarService->calendars->insert($calendar);
    }

    public function getEvents($accessToken, $calendarId, $dataI, $dataF)
    {
        $calendarService = $this->getCalendarService($accessToken);
        $events = $calendarService->events->listEvents($calendarId, [
            'timeMin' => $dataI,
            'timeMax' => $dataF,
            'orderBy' => 'startTime',
            'singleEvents' => true,
        ]);

        return $events->getItems();
    }

    public function createEvent($accessToken, $calendarId, $eventData)
    {
        $calendarService = $this->getCalendarService($accessToken);

        $isOnline = str_contains(
            strtolower($eventData['summary']),
            'online'
        );

        $eventBody = [
            'summary' => $eventData['summary'],
            'start' => [
                'dateTime' => $eventData['start']
            ],
            'end' => [
                'dateTime' => $eventData['end']
            ],
        ];

        if ($isOnline) {
            $eventBody['conferenceData'] = [
                'createRequest' => [
                    'requestId' => uniqid(),
                    'conferenceSolutionKey' => [
                        'type' => 'hangoutsMeet',
                    ],
                ],
            ];
        }

        $event = new \Google\Service\Calendar\Event($eventBody);

        return $calendarService->events->insert(
            $calendarId,
            $event,
            $isOnline ? ['conferenceDataVersion' => 1] : []
        );
    }

    public function getEvent($accessToken, $calendarId, $eventId)
    {
        $calendarService = $this->getCalendarService($accessToken);

        return $calendarService->events->get($calendarId, $eventId);
    }

    public function deleteEvent($accessToken, $calendarId, $eventId)
    {
        $calendarService = $this->getCalendarService($accessToken);
        $calendarService->events->delete($calendarId, $eventId);
    }

    public function getConnectedUserEmail($accessToken)
    {
        $calendarService = $this->getCalendarService($accessToken);
        $userInfo = $calendarService->calendars->get('primary');

        return $userInfo->id;

        return $userInfo;
    }

    public function listCalendars($accessToken)
    {
        if ($accessToken) {
            $calendarService = $this->getCalendarService($accessToken);
            $calendarList = $calendarService->calendarList->listCalendarList();

            return $calendarList->getItems();
        }
    }

    public function createEventFromSchedule($accessToken, $calendarId, $data, $hasMeetConference) {
        $calendarService = $this->getCalendarService($accessToken);

        $event = new \Google\Service\Calendar\Event($data);

        return $calendarService->events->insert(
            $calendarId,
            $event,
            $hasMeetConference ? ['conferenceDataVersion' => 1] : []
        );
    }

    public function updateEvent($accessToken, $calendarId, $eventId, $data, $hasMeetConference) {
        $calendarService = $this->getCalendarService($accessToken);

        $event = new \Google\Service\Calendar\Event($data);

        return $calendarService->events->update(
            $calendarId,
            $eventId,
            $event,
            $hasMeetConference ? ['conferenceDataVersion' => 1] : []
        );
    }
}
