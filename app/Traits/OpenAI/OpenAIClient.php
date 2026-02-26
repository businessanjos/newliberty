<?php

namespace App\Traits\OpenAI;

use App\Models\Company;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

trait OpenAIClient
{
    public function getCompanyClientToken(Company $company)
    {
        try {
            $api_name = str_replace('.','-',$company->currentPlan->aiModel->api_name);
            return config('openai.'. $api_name.'_key');
        } catch (\Throwable $th) {
            Log::channel('open-ai-client')->warning('Houve um erro ao buscar o token da OpenAI pertencente a companhia '. $th->getMessage());
            throw new \Exception('Houve um erro ao buscar o token da OpenAI pertencente a companhia');
        }
    }

    public function makeRequestToOpenAI($token, $method, $endpoint, $body = null, $params = [])
    {
        $url = config('openai.url').$endpoint;

        try {
            $response = Http::withToken($token)
            ->withHeaders([
                'OpenAI-Beta' => 'assistants=v2',
            ])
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
            Log::channel('open-ai-client')->warning('Houve um erro ao realizar a chamada para a OpenAI '. $th->getMessage());
            throw new \Exception('Houve um erro ao realizar a chamada para a OpenAI');
        }
    }

    public function makeRequestToOpenAIUsingCompany(Company $company, $method, $endpoint, $body = null, $params = [])
    {
        try {
            $token = config('openai.api_key');
            return $this->makeRequestToOpenAI($token, $method, $endpoint, $body, $params);
        } catch (\Throwable $th) {
            Log::channel('open-ai-client')->warning('Houve um erro ao realizar a chamada para a OpenAI usando a companhia '. $th->getMessage());
            throw new \Exception('Houve um erro ao realizar a chamada para a OpenAI usando a companhia');
        }
    }

    public function makeRequestToOpenAIWithFiles($token, $method, $endpoint, $file, $filename, $body = null)
    {
        $url = config('openai.url').$endpoint;

        try {
            $response = Http::withToken($token)
            ->attach(
                'file',
                $file,
                $filename
            )
            ->asMultipart()
            ->timeout(60)
            ->connectTimeout(60)
            ->post($url, $body);

            return $response;
        } catch (\Throwable $th) {
            Log::channel('open-ai-client')->warning('Houve um erro ao realizar a chamada para a OpenAI com arquivos '. $th->getMessage());
            throw new \Exception('Houve um erro ao realizar a chamada para a OpenAI com arquivos');
        }
    }

    public function makeRequestToOpenAIUsingCompanyWithFiles(Company $company, $method, $endpoint, $file, $filename, $body = null)
    {
        try {
            $token = config('openai.api_key');
            return $this->makeRequestToOpenAIWithFiles($token, $method, $endpoint, $file, $filename, $body);
        } catch (\Throwable $th) {
            Log::channel('open-ai-client')->warning('Houve um erro ao realizar a chamada para a OpenAI com arquivos usando a companhia '. $th->getMessage());
            throw new \Exception('Houve um erro ao realizar a chamada para a OpenAI com arquivos usando a companhia');
        }
    }

}

