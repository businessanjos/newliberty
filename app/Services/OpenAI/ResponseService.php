<?php

namespace App\Services\OpenAI;

use App\Traits\OpenAI\OpenAIClient;
use Illuminate\Support\Facades\Log;

class ResponseService
{
    use OpenAIClient;

    public function createResponse($instructions, $input)
    {
        try {
            $endpoint = '/responses';
            $body = [
                'model' => 'gpt-4.1',
                'instructions' => $instructions,
                'input' => $input,
                'text' => config('openai.text')
            ];

            $response = $this->makeRequestToOpenAI(config('openai.api_key'), 'POST', $endpoint, $body);

            if($response->successful()){
                return $response->json();
            }

            throw new \Exception(json_encode($response->json()));
        } catch (\Throwable $th) {
            Log::channel('open-ai-audios')->warning('Houve um erro ao criar uma response na Open AI'. $th->getMessage());
            throw new \Exception('Houve um erro ao criar uma response na Open AI');
        }
    }
}
