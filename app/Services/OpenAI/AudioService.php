<?php

namespace App\Services\OpenAI;

use App\Models\Company;
use App\Traits\OpenAI\OpenAIClient;
use Illuminate\Support\Facades\Log;

class AudioService
{
    use OpenAIClient;

    public function createTranscription(Company $company, $audio, $audioType = "audio.m4a")
    {
        try {
            $endpoint = '/audio/transcriptions';
            $body = [
                'model' => 'whisper-1',
                'file' => $audio,
                'language' => 'pt',
                'prompt' => 'Caso você não compreender o áudio não tente arriscar alguma coisa aleatória, não transcreva links',
                'response_format' => 'json'
            ];

            $response = $this->makeRequestToOpenAIUsingCompanyWithFiles($company, 'POST', $endpoint, $audio, $audioType, $body);

            if($response->successful()){
                return $response->json();
            }

            throw new \Exception(json_encode($response->json()));
        } catch (\Throwable $th) {
            Log::channel('open-ai-audios')->warning('Houve um erro ao criar a transcrição do áudio na Open AI'. $th->getMessage());
            throw new \Exception('Houve um erro ao criar a transcrição do áudio na Open AI');
        }
    }
}
