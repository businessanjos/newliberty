<?php

namespace App\Traits\Meta;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

trait MetaClient
{
    public function makeRequestToMeta($token, $method, $endpoint, $body = null, $params = [])
    {
        $url = config('meta.url_api').$endpoint;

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
            Log::channel('meta-client')->warning('Houve um erro ao realizar a chamada para a Meta '. $th->getMessage(). " " .$th->getTraceAsString());
            throw new \Exception('Houve um erro ao realizar a chamada para a Meta');
        }
    }

    public function makeRequestToMetaWithFilesProduct($token, $endpoint, $headers, $binary, $fullname)
    {
        $url = config('meta.url_api').$endpoint;

        try {
            $response = Http::withToken($token)
            ->withHeaders($headers)
            ->attach(
                'file',
                $binary,
                $fullname
            )
            ->attach(
                'messaging_product',
                'whatsapp'
            )
            ->asMultipart()
            ->timeout(60)
            ->connectTimeout(60)
            ->post($url);

            return $response;
        } catch (\Throwable $th) {
            Log::channel('meta-client')->warning('Houve um erro ao realizar a chamada para a Meta com arquivos '. $th->getMessage(). " " .$th->getTraceAsString());
            throw new \Exception('Houve um erro ao realizar a chamada para a Meta com arquivos');
        }
    }

    public function makeRequestToMetaWithFiles($token, $endpoint, $headers, $binary, $name, $fullname)
    {
        $url = config('meta.url_api').$endpoint;

        try {
            $response = Http::withToken($token)
            ->withHeaders($headers)
            ->attach(
                (string) $name,
                $binary,
                $fullname
            )
            ->asMultipart()
            ->timeout(60)
            ->connectTimeout(60)
            ->post($url);

            return $response;
        } catch (\Throwable $th) {
            Log::channel('meta-client')->warning('Houve um erro ao realizar a chamada para a Meta com arquivos '. $th->getMessage(). " " .$th->getTraceAsString());
            throw new \Exception('Houve um erro ao realizar a chamada para a Meta com arquivos');
        }
    }
}
