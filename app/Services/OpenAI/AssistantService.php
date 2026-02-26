<?php

namespace App\Services\OpenAI;

use App\Models\Company;
use App\Traits\OpenAI\OpenAIClient;
use Illuminate\Support\Facades\Log;
use App\Services\MCP\MCPClient;

class AssistantService
{
    use OpenAIClient;

    public function createCompanyAssistant(Company $company, $prompt)
    {
        try {
            $endpoint = '/assistants';
            $body = [
                'instructions' => $prompt,
                'tools' => (new MCPClient)->getTools(),
                'model' => $company->currentPlan->aiModel->api_name,
                #'response_format' => config('openai.response_format'),
                'temperature' => 1,
            ];

            $response = $this->makeRequestToOpenAIUsingCompany($company, 'POST', $endpoint, $body);

            if ($response->successful()) {
                return $response->json()['id'];
            }

            throw new \Exception(json_encode($response->json()));
        } catch (\Throwable $th) {
            Log::channel('open-ai-assistants')->warning('Houve um erro ao criar o assistente da companhia ' . $company->id . ' na OpenAI ' . $th->getMessage());
            throw new \Exception('Houve um erro ao criar o assistente da companhia na OpenAI');
        }
    }

    public function createCompanyFollowUpAssistant(Company $company, $prompt)
    {
        try {
            $endpoint = '/assistants';
            $body = [
                'instructions' => $prompt,
                #'tools' => (new MCPClient)->getTools(),
                'model' => $company->currentPlan->aiModel->api_name,
                'response_format' => config('openai.response_format'),
                'temperature' => 1,
            ];

            $response = $this->makeRequestToOpenAIUsingCompany($company, 'POST', $endpoint, $body);

            if ($response->successful()) {
                return $response->json()['id'];
            }

            throw new \Exception(json_encode($response->json()));
        } catch (\Throwable $th) {
            Log::channel('open-ai-assistants')->warning('Houve um erro ao criar o assistente da companhia ' . $company->id . ' na OpenAI ' . $th->getMessage());
            throw new \Exception('Houve um erro ao criar o assistente da companhia na OpenAI');
        }
    }


    public function editCompanyFollowUpAssistant(Company $company, $prompt)
    {
        try {
            $endpoint = '/assistants/' . $company->openai_assistant_follow_up_id;
            $body = [
                'instructions' => $prompt,
                'tools' => [],
                'model' => $company->currentPlan->aiModel->api_name,
                'response_format' => config('openai.response_format')
            ];

            $response = $this->makeRequestToOpenAIUsingCompany($company, 'POST', $endpoint, $body);

            if ($response->successful()) {
                return $response->json()['id'];
            }

            throw new \Exception(json_encode($response->json()));
        } catch (\Throwable $th) {
            Log::channel('open-ai-assistants')->warning('Houve um erro ao editar o assistente da companhia ' . $company->id . ' na OpenAI ' . $th->getMessage());
            throw new \Exception('Houve um erro ao editar o assistente da companhia na OpenAI');
        }
    }

    public function editCompanyAssistant(Company $company, $prompt)
    {
        try {
            $endpoint = '/assistants/' . $company->openai_assistant_id;
            $body = [
                'instructions' => $prompt,
                'tools' => is_null($company->google_token) ? [] : (new MCPClient)->getTools(),
                'model' => $company->currentPlan->aiModel->api_name,
                #'response_format' => config('openai.response_format')
            ];

            $response = $this->makeRequestToOpenAIUsingCompany($company, 'POST', $endpoint, $body);
            if ($response->successful()) {
                return $response->json()['id'];
            }

            throw new \Exception(json_encode($response->json()));
        } catch (\Throwable $th) {
            Log::channel('open-ai-assistants')->warning('Houve um erro ao editar o assistente da companhia ' . $company->id . ' na OpenAI ' . $th->getMessage());
            throw new \Exception('Houve um erro ao editar o assistente da companhia na OpenAI');
        }
    }

    public function editCompanyAssistantInsta(Company $company, $prompt)
    {
        try {
            $endpoint = '/assistants/' . $company->openai_assistant_insta_id;
            $body = [
                'instructions' => $prompt,
                'tools' => is_null($company->google_token) ? [] : (new MCPClient)->getTools(),
                'model' => $company->currentPlan->aiModel->api_name,
                #'response_format' => config('openai.response_format')
            ];

            $response = $this->makeRequestToOpenAIUsingCompany($company, 'POST', $endpoint, $body);
            if ($response->successful()) {
                return $response->json()['id'];
            }

            throw new \Exception(json_encode($response->json()));
        } catch (\Throwable $th) {
            Log::channel('open-ai-assistants')->warning('Houve um erro ao editar o assistente da companhia ' . $company->id . ' na OpenAI ' . $th->getMessage());
            throw new \Exception('Houve um erro ao editar o assistente da companhia na OpenAI');
        }
    }

    public function validateAssistant(Company $company)
    {
        try {
            $endpoint = '/assistants/' . $company->openai_assistant_id;

            $response = $this->makeRequestToOpenAIUsingCompany($company, 'GET', $endpoint);

            if ($response->status() == 404) {
                return false;
            }

            if ($response->successful()) {
                return true;
            }

            throw new \Exception(json_encode($response->json()));
        } catch (\Throwable $th) {
            Log::channel('open-ai-assistants')->warning('Houve um erro ao consultar o assistente da companhia ' . $company->id . ' na OpenaAI ' . $th->getMessage());
            throw new \Exception('Houve um erro ao consultar o assistente da companhia na OpenaAI ');
        }
    }


    public function getAssistant(Company $company)
    {
        try {
            $valid = $this->validateAssistant($company);

            if (!$valid) {
                $assistantId = $this->createCompanyAssistant($company, $company->getPromptAttribute());

                if (is_null($assistantId) || trim($assistantId) == '') {
                    throw new \Exception('Houve um erro ao obter o id do assistente criado na OpenAI');
                }

                $company->update(['openai_assistant_id' => $assistantId]);
                Log::channel('open-ai-assistants')->info('Novo assistente criado para a companhia ' . $company->id . ' assistente ' . $assistantId);
            }

            return $company->openai_assistant_id;
        } catch (\Throwable $th) {
            Log::channel('open-ai-assistants')->warning('Houve um erro ao buscar o assistente da companhia ' . $company->id . ' na OpenAI ' . $th->getMessage());
            throw new \Exception('Houve um erro ao buscar o assistente da companhia na OpenAI');
        }
    }

    public function validateFollowUpAssistant(Company $company)
    {
        try {
            if (is_null($company->openai_assistant_follow_up_id)) {
                return false;
            }

            $endpoint = '/assistants/' . $company->openai_assistant_follow_up_id;

            $response = $this->makeRequestToOpenAIUsingCompany($company, 'GET', $endpoint);

            if ($response->status() == 404) {
                return false;
            }

            if ($response->successful()) {
                return true;
            }

            throw new \Exception(json_encode($response->json()));
        } catch (\Throwable $th) {
            Log::channel('open-ai-assistants')->warning('Houve um erro ao consultar o assistente de followUP da companhia ' . $company->id . ' na OpenaAI ' . $th->getMessage());
            throw new \Exception('Houve um erro ao consultar o assistente de followUP da companhia na OpenaAI ');
        }
    }


    public function getFollowUpAssistant(Company $company)
    {
        try {
            $valid = $this->validateFollowUpAssistant($company);
            if (!$valid) {
                $assistantId = $this->createCompanyFollowUpAssistant($company, $company->ai_prompt_follow_up);
                if (is_null($assistantId) || trim($assistantId) == '') {
                    throw new \Exception('Houve um erro ao obter o id do assistente criado na OpenAI');
                }

                $company->update(['openai_assistant_follow_up_id' => $assistantId]);
                Log::channel('open-ai-assistants')->info('Novo assistente criado para a companhia ' . $company->id . ' assistente ' . $assistantId);
            }

            return $company->openai_assistant_follow_up_id;
        } catch (\Throwable $th) {
            Log::channel('open-ai-assistants')->warning('Houve um erro ao buscar o assistente da companhia ' . $company->id . ' na OpenAI ' . $th->getMessage());
            throw new \Exception('Houve um erro ao buscar o assistente da companhia na OpenAI');
        }
    }
}
