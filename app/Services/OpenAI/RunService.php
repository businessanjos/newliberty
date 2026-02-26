<?php

namespace App\Services\OpenAI;

use App\Models\Company;
use App\Traits\OpenAI\OpenAIClient;
use Illuminate\Support\Facades\Log;

class RunService
{
    use OpenAIClient;

    public function createRun($threadId, $params)
    {
        try {
            $endpoint = '/threads/'.$threadId.'/runs';

            $response = $this->makeRequestToOpenAI(config('openai.api_key'), 'POST', $endpoint,$params);

            if($response->successful()){
                return $response->json();
            }

            throw new \Exception(json_encode($response->json()));
        } catch (\Throwable $th) {
            Log::channel('open-ai-runs')->warning('Houve um erro ao criar a run da thread '.$threadId.' na Open AI '. $th->getMessage());
            throw new \Exception('Houve um erro ao consultar a run na Open AI');
        }
    }
    public function getRun($threadId, $runId)
    {
        try {
            $endpoint = '/threads/'.$threadId.'/runs/'.$runId;
            $response = $this->makeRequestToOpenAI(config('openai.api_key'), 'GET', $endpoint);

            if($response->successful()){
                return $response->json();
            }

            throw new \Exception(json_encode($response->json()));
        } catch (\Throwable $th) {
            Log::channel('open-ai-runs')->warning('Houve um erro ao consultar a run '.$runId.' da thread '.$threadId.' na Open AI '. $th->getMessage());
            throw new \Exception('Houve um erro ao consultar a run na Open AI');
        }
    }

    public function sendToolResponse($tools_outputs, $threadId, $runId)
    {
        try {
            $endpoint = '/threads/'.$threadId.'/runs/'.$runId.'/submit_tool_outputs';
            $response = $this->makeRequestToOpenAI(config('openai.api_key'), 'POST', $endpoint, $tools_outputs);

            if($response->successful()){
                return $response->json();
            }

            throw new \Exception(json_encode($response->json()));
        } catch (\Throwable $th) {
            Log::channel('open-ai-runs')->warning('Houve um erro ao consultar a run '.$runId.' da thread '.$threadId.' na Open AI '. $th->getMessage());
            throw new \Exception('Houve um erro ao consultar a run na Open AI');
        }
    }

    public function cancelRun($threadId, $runId)
    {
        try {
            $endpoint = '/threads/'.$threadId.'/runs/'.$runId.'/cancel';
            $response = $this->makeRequestToOpenAI(config('openai.api_key'), 'POST', $endpoint);

            if($response->successful()){
                return $response->json();
            }

            throw new \Exception(json_encode($response->json()));
        } catch (\Throwable $th) {
            Log::channel('open-ai-runs')->warning('Houve um erro ao cancelar a run '.$runId.' da thread '.$threadId.' na Open AI '. $th->getMessage());
            throw new \Exception('Houve um erro ao cancelar a run na Open AI');
        }
    }

    public function listRunMessages($threadId, $runId)
    {
        try {
            $endpoint = '/threads/'.$threadId.'/messages';

            $response = $this->makeRequestToOpenAI(config('openai.api_key'), 'GET', $endpoint, params: ['run_id' => $runId, 'order' => 'desc']);

            if($response->successful()){
                return $response->json();
            }

            throw new \Exception(json_encode($response->json()));
        } catch (\Throwable $th) {
            Log::channel('open-ai-runs')->warning('Houve um erro ao consultar as mensagens da run '.$runId.' da thread '.$threadId.' na Open AI'. $th->getMessage());
            throw new \Exception('Houve um erro ao consultar as mensagens da run na Open AI');
        }
    }
}
