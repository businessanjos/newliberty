<?php

namespace App\Services\OpenAI;

use App\Models\Company;
use App\Traits\OpenAI\OpenAIClient;
use Illuminate\Support\Facades\Log;
use Modules\Contacts\Models\Contact;
use Modules\Wpbox\Models\Message;

class ThreadService
{
    use OpenAIClient;

    public $assistantService;

    public function __construct()
    {
        $this->assistantService = new AssistantService();
    }

    public function validateThread(Company $company, $thread_id)
    {
        try {
            $endpoint = '/threads/' . $thread_id;

            $response = $this->makeRequestToOpenAIUsingCompany($company, 'GET', $endpoint);

            if ($response->status() == 404 || $response->status() == 403) {
                return false;
            }

            if ($response->successful()) {
                return true;
            }

            throw new \Exception(json_encode($response->json()));
        } catch (\Throwable $th) {
            Log::channel('open-ai-threads')->warning('Houve um erro ao consultar a thread na OpenaAI ' . $th->getMessage());
            throw new \Exception('Houve um erro ao consultar a thread na OpenaAI ');
        }
    }


    public function editMessage($company, $thread_id, $message_id, $content)
    {
        try {
            $company = $company;
            $endpoint = '/threads/' . $thread_id . '/messages/' . $message_id;
            $body = [
                'content' => $content,
            ];

            $response = $this->makeRequestToOpenAIUsingCompany($company, 'POST', $endpoint, $body);

            if ($response->successful()) {
                return $response->json()['id'];
            }

            throw new \Exception(json_encode($response->json()));
        } catch (\Throwable $th) {
            Log::channel('open-ai-threads')->warning('Houve um erro ao editar uma mensagem a thread na OpenAI ' . $th->getMessage());
            throw new \Exception('Houve um erro ao adicionar uma mensagem a thread do contato  na OpenAI ');
        }
    }

    public function createThread(Company $company)
    {
        try {
            $endpoint = '/threads';

            $response = $this->makeRequestToOpenAIUsingCompany($company, 'POST', $endpoint);

            if ($response->successful()) {
                return $response->json()['id'];
            }

            throw new \Exception(json_encode($response->json()));
        } catch (\Throwable $th) {
            Log::channel('open-ai-threads')->warning('Houve um erro ao criar a thread na OpenAI ' . $th->getMessage());
            throw new \Exception('Houve um erro ao criar a thread na OpenAI ');
        }
    }

    public function createThreadWithMessages(Company $company, $messages)
    {
        try {
            $endpoint = '/threads';

            $body['messages'] = $messages;

            $response = $this->makeRequestToOpenAIUsingCompany($company, 'POST', $endpoint, $body);

            if ($response->successful()) {
                return $response->json()['id'];
            }

            throw new \Exception(json_encode($response->json()));
        } catch (\Throwable $th) {
            Log::channel('open-ai-threads')->warning('Houve um erro ao criar a thread na OpenAI ' . $th->getMessage());
            throw new \Exception('Houve um erro ao criar a thread na OpenAI ');
        }
    }


    public function getContactThread(Contact $contact)
    {
        try {
            $company = $contact->company;

            $valid = $this->validateThread($company, $contact->external_thread_id);

            if (!$valid) {

                $threadId = $this->createThread($company);

                if (is_null($threadId) || trim($threadId) == '') {
                    throw new \Exception('Houve um erro ao obter o id da thread criada na OpenAI');
                }

                $contact->update(['external_thread_id' => $threadId]);
                Log::channel('open-ai-threads')->info('Nova thread criada para o usuário ' . $contact->id . ' thread ' . $threadId);
            }

            return $contact->external_thread_id;
        } catch (\Throwable $th) {
            Log::channel('open-ai-threads')->warning('Houve um erro ao buscar a thread na OpenAI ' . $th->getMessage());
            throw new \Exception('Houve um erro ao buscar a thread na OpenAI');
        }
    }

    public function addContactMsgToThread(Contact $contact, $message, $role)
    {
        try {
            $company = $contact->company;
            $endpoint = '/threads/' . $contact->external_thread_id . '/messages';
            $body = [
                'role' => $role,
                'content' => $message,
            ];

            $response = $this->makeRequestToOpenAIUsingCompany($company, 'POST', $endpoint, $body);

            if ($response->successful()) {
                return $response->json()['id'];
            }

            throw new \Exception(json_encode($response->json()));
        } catch (\Throwable $th) {
            Log::channel('open-ai-threads')->warning('Houve um erro ao adicionar uma mensagem a thread ' . $contact->external_thread_id . ' do contato ' . $contact->id . ' na OpenAI ' . $th->getMessage());
            throw new \Exception('Houve um erro ao adicionar uma mensagem a thread do contato ' . $contact->id . ' na OpenAI ');
        }
    }

    public function addMsgToThread($company, $thread_id, $message, $role)
    {
        try {
            $company = $company;
            $endpoint = '/threads/' . $thread_id . '/messages';
            $body = [
                'role' => $role,
                'content' => $message,
            ];

            $response = $this->makeRequestToOpenAIUsingCompany($company, 'POST', $endpoint, $body);

            if ($response->successful()) {
                return $response->json()['id'];
            }

            throw new \Exception(json_encode($response->json()));
        } catch (\Throwable $th) {
            Log::channel('open-ai-threads')->warning('Houve um erro ao adicionar uma mensagem a thread na OpenAI ' . $th->getMessage());
            throw new \Exception('Houve um erro ao adicionar uma mensagem a thread do contato  na OpenAI ');
        }
    }

    // Roda as mensagens do chat
    public function runContactThread(Contact $contact)
    {
        try {
            $company = $contact->company;
            $endpoint = '/threads/' . $contact->external_thread_id . '/runs';
            $body = [
                'assistant_id' => $contact->is_instagram == 1 ? $company->openai_assistant_insta_id : $company->openai_assistant_id
            ];
         
            $response = $this->makeRequestToOpenAIUsingCompany($company, 'POST', $endpoint, $body);

            if ($response->successful()) {
                return $response->json();
            }

            throw new \Exception($response->json());
        } catch (\Throwable $th) {
            Log::channel('open-ai-threads')->warning('Houve um erro ao rodar a thread ' . $contact->external_thread_id . ' do contato ' . $contact->id . ' na OpenAI ' . $th->getMessage());
            throw new \Exception('Houve um erro ao rodar a thread do contato ' . $contact->id . ' na OpenAI ');
        }
    }

    public function runContactThreadFollowUp(Contact $contact)
    {
        try {
            $company = $contact->company;
            $assistantId = $this->assistantService->getFollowUpAssistant($company);
            $endpoint = '/threads/' . $contact->external_thread_id . '/runs';
            $body = [
                'assistant_id' => $assistantId,
                'stream' => true
            ];

            $response = $this->makeRequestToOpenAIUsingCompany($company, 'POST', $endpoint, $body);

            if ($response->successful()) {
                return $response->body();
            }

            throw new \Exception($response->body());
        } catch (\Throwable $th) {
            Log::channel('open-ai-threads')->warning('Houve um erro ao rodar a thread ' . $contact->external_thread_id . ' do contato ' . $contact->id . ' na OpenAI no follow UP' . $th->getMessage());
            throw new \Exception('Houve um erro ao rodar a thread do contato ' . $contact->id . ' na OpenAI no follow UP');
        }
    }

    public function getThreadMessageById(Contact $contact, Message $lastMessage)
    {
        try {
            $company = $contact->company;
            $endpoint = '/threads/' . $contact->external_thread_id . '/messages/' . $lastMessage->openai_msg_id;

            $response = $this->makeRequestToOpenAI(config('openai.api_key'), 'GT', $endpoint);

            if ($response->successful()) {
                return $response->json();
            }

            throw new \Exception($response->json());
        } catch (\Throwable $th) {
            Log::channel('open-ai-threads')->warning('Houve um erro ao buscar a mensagem ' . $lastMessage->openai_msg_id . ' na thread ' . $contact->external_thread_id . ' do contato ' . $contact->id . ' na OpenAI ' . $th->getMessage());
            throw new \Exception('Houve um erro ao buscar uma mensagem na thread do contato ' . $contact->id . ' na OpenAI ');
        }
    }

    public function listThreadMessagesByRunId(Contact $contact, $runId)
    {
        try {
            $company = $contact->company;
            $endpoint = '/threads/' . $contact->external_thread_id . '/messages';
            $params = ['run_id' => $runId, 'order' => 'asc'];

            $response = $this->makeRequestToOpenAIUsingCompany($company, 'GET', $endpoint, null, $params);

            if ($response->successful()) {
                return $response->json()['data'];
            }

            throw new \Exception($response->json());
        } catch (\Throwable $th) {
            Log::channel('open-ai-threads')->warning('Houve um erro ao listar as mensagens pela run ' . $runId . ' na thread ' . $contact->external_thread_id . ' do contato ' . $contact->id . ' na OpenAI ' . $th->getMessage());
            throw new \Exception('Houve um erro ao listar as mensagens pela run ' . $contact->id . ' na OpenAI ');
        }
    }


    public function listThreadMessages(Contact $contact)
    {
        try {
            $company = $contact->company;
            $endpoint = '/threads/' . $contact->external_thread_id . '/messages';
            $params = ['order' => 'desc', 'limit' => 100];

            $response = $this->makeRequestToOpenAIUsingCompany($company, 'GET', $endpoint, null, $params);

            if ($response->successful()) {
                return $response->json()['data'];
            }

            throw new \Exception($response->json());
        } catch (\Throwable $th) {
            Log::channel('open-ai-threads')->warning('Houve um erro ao listar as mensagens pela thread ' . $contact->external_thread_id . ' do contato ' . $contact->id . ' na OpenAI ' . $th->getMessage());
            throw new \Exception('Houve um erro ao listar as mensagens pela thread ' . $contact->id . ' na OpenAI ');
        }
    }

    public function createNewCopyThread(Contact $contact)
    {
        try {
            $oldThread = $contact->external_thread_id;
            $listMessages = $this->listThreadMessages($contact);

            $newThreadMessages = [];
            foreach ($listMessages as $message) {
                $content = $message['content'][0]['text']['value'];
                $newThreadMessages[] = ['role' => $message['role'], 'content' => $content];
            }
            $newThreadMessages = array_reverse($newThreadMessages);

            $thread_id = $this->createThreadWithMessages($contact->company, $newThreadMessages);
            $contact->update(['external_thread_id' => $thread_id]);
            Log::channel('open-ai-threads')->info('Cópia de thread criada para o usuário ' . $contact->id . ' thread antiga ' . $oldThread . ' nova thread ' . $thread_id);

            return $contact;
        } catch (\Throwable $th) {
            Log::channel('open-ai-threads')->warning('Houve um erro ao copiar as mensagens da thread do contato ' . $contact->id . ' na OpenAI ' . $th->getMessage());
            throw new \Exception('Houve um erro ao copiar as mensagens da thread do contato ' . $contact->id . ' na OpenAI ');
        }
    }

    public function listOnlyThreadMessages($company, $thread_id)
    {
        try {
            $endpoint = '/threads/' . $thread_id . '/messages';
            $params = ['order' => 'desc', 'limit' => 100];

            $response = $this->makeRequestToOpenAIUsingCompany($company, 'GET', $endpoint, null, $params);

            if ($response->successful()) {
                return $response->json()['data'];
            }

            throw new \Exception($response->json());
        } catch (\Throwable $th) {
            Log::channel('open-ai-threads')->warning('Houve um erro ao listar as mensagens pela thread ' . $thread_id . ' do contato na OpenAI ' . $th->getMessage());
            throw new \Exception('Houve um erro ao listar as mensagens pela thread na OpenAI ');
        }
    }
}
