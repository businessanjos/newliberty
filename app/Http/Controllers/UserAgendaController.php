<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Establishment;
use App\Models\User;
use App\Models\UserAgenda;
use App\Services\Google\GoogleCalendarService;
use Illuminate\Support\Facades\Log;

class UserAgendaController extends Controller
{
    public function userSetup(GoogleCalendarService $calendarService)
    {
        $user = User::where('id', auth()->user()->id)->first();
        $tokenData = $user->google_token;
        if ($tokenData == null) {
            return view('user-agenda.setup', [
                'user' => $user,
            ]);
        } else {
            $email = $calendarService->getConnectedUserEmail($tokenData);
            $calendars = $calendarService->listCalendars($tokenData);

            return view('user-agenda.setup', [
                'user' => $user,
                'googleEmail' => $email,
                'calendars' => $calendars,
            ]);
        }
    }

    public function create($user_id)
    {
        $user = User::find(auth()->user()->id);

        if (is_null($user->google_token)) {
            return redirect()->route('user-agenda.setup');
        }

        return view('user-agenda.create', ['user_id' => $user_id]);
    }

    public function edit($user_id, $agenda_id)
    {
        return view('user-agenda.edit', ['user_id' => $user_id, 'agenda_id' => $agenda_id]);
    }

    public function index()
    {
        return view('user-agenda.index');
    }

    public function disconnectUserGoogle() {
        $user = User::where('id', auth()->user()->id)->first();

        try {
            $user->update([
                'google_token' => null
            ]);

            if ($user->agenda) {
                $user->agenda->userAgendaDays()->delete();
                $user->agenda->delete();
            }

            return response()->json([
                'success' => true,
                'message' => 'Agenda do Google desconectada com sucesso.'
            ]);
        } catch (\Throwable $th) {
            Log::channel('google-agenda')->warning('Houve um erro ao desconectar a agenda do user: ' . $user->id . ' -> erro ' . $th->getMessage());
        }
    }
}
