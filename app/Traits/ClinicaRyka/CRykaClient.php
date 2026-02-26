<?php

namespace App\Traits\ClinicaRyka;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

trait CRykaClient
{
    public function makeRequestCRyka($token, $method, $endpoint, $body = null, $params = [])
    {
        $url = config('clinicaryka.url').$endpoint;

        try {
            $response = Http::withToken($token)
            ->withQueryParameters($params)
            ->timeout(60)
            ->connectTimeout(60)
            ->send(
                $method,
                $url,
                [
                    'json' => $body
                ]
            );

            return $response;
        } catch (\Throwable $th) {
            Log::channel('clinica-ryka-client')->warning('Houve um erro ao realizar a chamada para o Clinica Ryka '. $th->getMessage());
            throw new \Exception('Houve um erro ao realizar a chamada para a Clinica Ryka');
        }
    }
}
