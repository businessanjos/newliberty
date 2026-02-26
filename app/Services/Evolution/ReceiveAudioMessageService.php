<?php

namespace App\Services\Evolution;

use App\Models\Company;
use Tymon\JWTAuth\Facades\JWTAuth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

class ReceiveAudioMessageService
{
    public function getAudioMp4(Company $company, $id)
    {
        try {
            $endpoint = '/chat/getBase64FromMediaMessage/'.$company->getConfig('evolution_instance_name');
            $url = config('evolution.url').$endpoint;
            $body = [
                "message" => [
                    "key" => [
                        "id" => $id
                    ]
                ],
                "convertToMp4" => true
            ];

            $jwt = JWTAuth::fromUser($company);
            $response = Http::withToken($jwt)
            ->withHeaders([
                'apikey' => $company->getConfig('evolution_instance_token'),
                'Content-Type' => 'application/json',
                'x-client-id' => $company->id
            ])
            ->timeout(300) 
            ->post($url, $body);

            if($response->successful()){
                return $response->json();
            }

            throw new \Exception(json_encode($response->json()));
        } catch (\Throwable $th) {
            Log::channel('open-ai-audios')->warning('Houve um erro ao buscar o áudio em MP4 no evolution '. $th->getMessage());
            throw new \Exception('Houve um erro ao buscar o áudio em MP4 no evolution');
        }
    }
}
