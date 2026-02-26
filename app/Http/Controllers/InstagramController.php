<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Laravel\Socialite\Facades\Socialite;
use Log;
use Str;

class InstagramController extends Controller
{
    public $url = 'https://api.instagram.com/';
    public $urlSubscribe = 'https://graph.instagram.com/v24.0/';
    public $urlGetToken = 'https://graph.instagram.com/access_token';

    public function fetchInstagram(Request $request)
    {
        $code = $request->json('code') ?? $request->input('code');

        $response = Http::asForm()
        ->timeout(30)
        ->post($this->mountUrl('oauth/access_token'), [
            'client_id'     => env('INSTAGRAM_CLIENT_ID'),
            'client_secret' => env('INSTAGRAM_CLIENT_SECRET'),
            'grant_type'    => 'authorization_code',
            'code'          => $code,
            'redirect_uri'  => env('INSTAGRAM_REDIRECT_URI'),
        ]);

        if ($response->failed()) {
            return response()->json(['error' => 'Erro ao se conectar com o instagram. Tente novamente.'], 400);
        }

        $accessToken = $response->json()['access_token'];

        $response = Http::get($this->urlGetToken, [
           'grant_type' => 'ig_exchange_token',
           'client_secret' => env('INSTAGRAM_CLIENT_SECRET'),
           'access_token' => $accessToken
        ]);

        if ($response->failed()) {
            return response()->json(['error' => 'Erro ao gerar token de longa duração'], 400);
        }

        $accessToken = $response->json()['access_token'];

        $response = Http::timeout(30)
            ->withHeaders([
                'Authorization' => 'Bearer ' . $accessToken
            ])
            ->get($this->urlSubscribe . 'me?fields=user_id,name,username');

        if ($response->failed()) {
            return response()->json(['error' => 'Erro ao obter dados do Usuário. Tente novamente.'], 400);
        }

        $userId = $response->json()['user_id'];

        $response = Http::timeout(30)
            ->withQueryParameters([
                'subscribed_fields' => 'messages',
                'access_token' => $accessToken
            ])
            ->post($this->urlSubscribe . 'me/subscribed_apps');

        if ($response->failed()) {
            return response()->json(['error' => 'Erro ao inscrever o usuário no App. Tente novamente.'], 400);
        }

        try {
            DB::beginTransaction();

            $company = Company::find(session('company_id'));
            $company->setConfig('instagram_access_token', $accessToken);
            $company->setConfig('instagram_account_id', $userId);
            $company->setConfig('instagram_settings', "messages");
            $company->setConfig('instagram_settings_done', "yes");

            DB::commit();

            return response()->json(['success' => 'Autenticado com sucesso!']);
        } catch (\Throwable $th) {
            DB::rollback();
            Log::warning($th);
            return response()->json(['error' => 'Erro ao se conectar com o facebook. Tente novamente.'], 400);
        }
    }

    public function revoke()
    {
        $user = Auth::user();
        $accessToken = $user->company->getConfig('instagram_access_token');
        $userId = $user->company->getConfig('instagram_account_id');

        if ($accessToken) {
            $response = Http::timeout(30)
                ->withHeaders([
                'Authorization' => 'Bearer ' . $accessToken
                ])
                ->delete($this->urlSubscribe . $userId . '/subscribed_apps');

            if ($response->failed()) {
                Log::info($response->json());
                return response()->json(['error' => 'Erro ao se desconectar do instagram. Tente novamente.'], 400);
            } else {
                Log::info($response->json());
            }
        }

        $company = $user->company;
        $company->setConfig('instagram_access_token', null);
        $company->setConfig('instagram_account_id', null);
        $company->setConfig('instagram_settings', null);
        $company->setConfig('instagram_settings_done', null);

        return response()->json(['message' => 'Conta desconectada com sucesso!']);
    }

    private function mountUrl($target)
    {
        return Str::of($this->url)
            ->finish('/')
            ->append($target);
    }
}
