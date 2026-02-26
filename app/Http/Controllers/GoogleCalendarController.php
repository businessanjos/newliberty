<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\User;
use App\Services\Google\GoogleCalendarService;

class GoogleCalendarController extends Controller
{
    public function redirectToGoogle(GoogleCalendarService $googleService)
    {
        if (auth()->user()->hasRole('staff')) {
            User::where('id', auth()->user()->id)->first();
            $client = $googleService->userGetClient();
        }
        else {
            $company = Company::find(session('company_id'));
            $client = $googleService->getClient($company);
        }
       
        $authUrl = $client->createAuthUrl();

        return redirect()->away($authUrl);
    }

    public function handleGoogleCallback(GoogleCalendarService $googleService)
    {
        if (auth()->user()->hasRole('staff')) {
            $user = User::where('id', auth()->user()->id)->first();
            $client = $googleService->userGetClient();
        }
        else {
            $company = Company::find(session('company_id'));
            $client = $googleService->getClient($company);
        }

        if (request('code')) {
            $token = $client->fetchAccessTokenWithAuthCode(request('code'));

            if (!isset($token['error'])) {
                if (auth()->user()->hasRole('staff')) {
                    $user->update(['google_token' => json_encode($token)]);
                    return redirect()->route('user-agenda.setup')->with('success', 'A sua agenda google foi sincronizada com sucesso!');
                }
                
                else {
                    $company->update(['google_token' => json_encode($token)]);
                    return redirect()->route('agenda.setup')->with('success', 'A sua agenda google foi sincronizada com sucesso!');
                }
                
                if (session('establishment_id') != null) {
                    $establishmentId = session('establishment_id');
                    session()->forget('establishment_id');
                    return redirect()->route('estabelecimentos.agenda.create', $establishmentId)->with('success', 'A sua agenda google foi sincronizada com sucesso!');
                }

            }
        }

        return redirect()->route('agenda.setup')->with('error', 'Houve um erro ao sincronizar a sua agenda do google');
    }


    public function logoutGoogle()
    {
        $company = Company::find(session('company_id'));

        $googleService = new GoogleCalendarService();
        if (auth()->user()->hasRole('staff')) {
            $client = $googleService->userGetClient();
        }
        else {
            $client = $googleService->getClient($company);
        }
        $client->revokeToken();

        $company = Company::find(session('company_id'));
        $company->update(['google_token' => null]);

        return redirect()->route('agenda.setup')->with('success', 'Agenda do google desconectada com sucesso.');
    }
}
