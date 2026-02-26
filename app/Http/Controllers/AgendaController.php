<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Establishment;
use App\Models\User;
use App\Services\Google\GoogleCalendarService;
use Illuminate\Support\Facades\Session;

class AgendaController extends Controller
{
    public function setup(GoogleCalendarService $calendarService)
    {
        $company = Company::find(session('company_id'));
        $tokenData = $company->google_token;
        if ($tokenData == null) {
            return view('agenda.setup', [
                'company' => $company,
            ]);
        } else {
            $email = $calendarService->getConnectedUserEmail($tokenData);
            $calendars = $calendarService->listCalendars($tokenData);

            return view('agenda.setup', [
                'company' => $company,
                'googleEmail' => $email,
                'calendars' => $calendars,
            ]);
        }
    }

    public function create($establishment_id)
    {
        $establishment = Establishment::with('agenda')->find($establishment_id);
        $agenda = $establishment->agenda;

        if (!is_null($agenda)) {
            return redirect()->route('estabelecimentos.agenda.edit', [$establishment_id, $agenda->id]);
        }

        $company = Company::find(session('company_id'));

        if (is_null($company->google_token)) {
            session(['establishment_id' => $establishment->id]);
            return redirect()->route('agenda.setup');
        }

        return view('agenda.create', ['establishment_id' => $establishment_id]);
    }

    public function edit($establishment_id, $agenda_id)
    {
        return view('agenda.edit', ['establishment_id' => $establishment_id, 'agenda_id' => $agenda_id]);
    }

    public function index()
    {
        return view('agenda.index');
    }
}
