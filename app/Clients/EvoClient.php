<?php

namespace App\Clients;

use App\Models\Company;
use Tymon\JWTAuth\Facades\JWTAuth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class EvoClient
{
    public function makeRequest($method, $endpoint, $x_client, $body = null)
    {
        $url = config('evolution.url') . $endpoint;
        $company = Company::find($x_client);
        $jwt = JWTAuth::fromUser($company);
        $token = $company->getConfig('evolution_instance_token');

        try {
            $response = Http::withToken($jwt)
                ->withHeaders([
                    'apikey' => $token,
                    'x-client-id' => $x_client
                ])->send(
                    $method,
                    $url,
                    [
                        'json' => $body
                    ]
                );

            if ($response->successful()) {
                return $response->json();
            }

            throw new \Exception(json_encode($response->json()));
        } catch (\Throwable $th) {
            Log::channel('evolution-client')->warning('Houve um erro ao realizar uma request para o evolution -> ' . $th->getMessage(). ' - ' . $th->getTraceAsString());
            throw new \Exception('Erro no client do evolution');
        }
    }
}
