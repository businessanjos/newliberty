<?php

namespace App\Helpers;

use App\Models\Company;
use App\Jobs\HandleVectorFile;
use Modules\Wpbox\Models\Reply;
use Modules\Wpbox\Models\Message;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use Modules\Contacts\Models\Contact;
use App\Models\AggregatedMessageUser;
use Illuminate\Support\Facades\Storage;

class OpenAiHelper
{
    private $client;
    private $url;

    public function __construct()
    {
        $this->client = Http::withToken(env('OPENAI_API_KEY'))
        ->withHeaders([
            'OpenAI-Beta' => 'assistants=v2',
        ]);

        $this->url = "https://api.openai.com/v1/";
    }

    public function validateCompanyThread(Company $company)
    {
        try {
            $response = $this->getCompanyClient($company)->post($this->url . 'threads/'.$company->external_thread_id);

            if($response->status() == 400){
                return false;
            }

            if($response->successful()){
                return true;
            }

            throw new \Exception('Houve um erro ao consultar a thread na OpenaAI -> FIM');
        } catch (\Throwable $th) {
            throw new \Exception('Houve um erro ao consultar a thread na OpenaAI '.$th->getMessage());
        }
    }

    public function getOpenAiResponseText($response, $contact, $company)
    {
        if(!$response->successful()){
            $json = $response->json();

            $errType = $json['error']['type'];

            if($errType == "invalid_request_error")
            {
                $result = $this->validateCompanyThread($company);

                if(!$result){
                    $contact->update(['external_thread_id' => null]);
                }
            }

            throw new \Exception('Houve um erro ao obter a resposta da openAI ', json_encode($json));
        }

        try {
            $textAi = $this->getThreadRunResponse($response->body())['data']->content[0]->text->value;
            if(trim($textAi) == ''){
                throw new \Exception('Houve um erro ao obter a resposta da openAI ', $response->body());
            }
             return $textAi;

        } catch (\Throwable $th) {
            throw new \Exception($th->getMessage(). ' '. $response->body());
        }
    }

    public function getCompanyClient(Company $company)
    {
        #$api_name = str_replace('.','-',$company->currentPlan->aiModel->api_name);
        return Http::withToken(config('openai.api_key'))
        ->withHeaders([
            'OpenAI-Beta' => 'assistants=v2',
        ]);
    }

    // Cria um assistente
    public function createAssistant (Reply $assistant) {
        $vectorStore = $this->createVectorStore();

        $response = $this->client->post($this->url . 'assistants', [
                'instructions' => $this->getInstructions($assistant),
                'name' => $assistant->name,
                'tools' => [
                    [
                        'type' => 'file_search',
                    ],
                ],
                'tool_resources' => [
                    'file_search' => [
                        'vector_store_ids' => [
                            $vectorStore['id']
                        ]
                    ]
                ],
                'model' => 'gpt-4o-mini',
                'temperature' => 1,
                #'max_completion_tokens' => 20
            ])->json();

        return $response;
    }

    // Cria um assistente
    public function createAssistantWithoutFiles (Company $company) {
        try {
            $instructions = $company->getPromptAttribute();

            $response = $this->getCompanyClient($company)->post($this->url . 'assistants', [
                'instructions' => $instructions,
                'tools' => [
                    [
                        'type' => 'file_search',
                    ],
                ],
                'model' => $company->currentPlan->aiModel->api_name ?? 'gpt-4o-mini',
                'temperature' => 1,
            ]);



            if(!$response->successful()){
                throw new \Exception('Houve um erro ao criar o assistente de IA '. json_encode($response->json()));
            }

            return $response->json();
        } catch (\Throwable $th) {
            throw new \Exception($th->getMessage());
        }
    }

    public function editCompanyAssistant (Company $company) {
        try {
            $response = $this->getCompanyClient($company)->post($this->url . 'assistants/' . $company->openai_assistant_id, [
                'instructions' => $company->getPromptAttribute()
            ]);

            if(!$response->successful()){
                throw new \Exception('Houve um erro ao editar o assistente de IA');
            }

            return $response->json();
        } catch (\Throwable $th) {
           throw new \Exception($th->getMessage());
        }
    }

    // Edita um assistente
    public function editAssistant (Reply $assistant) {
        $response = $this->client->post($this->url . 'assistants/' . $assistant->external_assistant_id, [
            'instructions' => $this->getInstructions($assistant),
            'name' => $assistant->name,
        ])->json();

        return $response;
    }

    // Deleta um assistente
    public function deleteAssistant (Reply $assistant) {
        $response = $this->client->delete($this->url . 'assistants/' . $assistant->external_assistant_id)->json();

        return $response;
    }

    public function deleteCompanyAssistant (Company $company) {
        $response = $this->client->delete($this->url . 'companys/' . $company->openai_assistant_id)->json();

        return $response;
    }

    public function uploadFile ($file) {
        $response = $this->client->attach('file', fopen(Storage::disk('public_uploads')->path($file->url), 'r'), $file->name)
            ->post($this->url . 'files', [
                'purpose' => 'assistants',
            ])->json();

        $file->update([
            'external_file_id' => $response['id']
        ]);

        HandleVectorFile::dispatch($file->external_file_id, $file->reply->external_vector_store_id);

        return $response;
    }

    public function deleteFile ($file) {
        $response = $this->client->delete($this->url . 'files/' . $file->external_file_id)->json();

        return $response;
    }

    // Cria um chat
    public function createThread () {
        return $this->client->post($this->url . 'threads')->json();
    }

    public function createCompanyThread (Company $company) {
        return $this->getCompanyClient($company)->post($this->url . 'threads')->json();
    }

    public function addThreadMessage($message, Contact $contact, $role)
    {
        try {
            $company = $contact->company;
            $this->getCompanyClient($company)->post($this->url . 'threads/' . $contact->external_thread_id . '/messages', [
                'role' => $role,
                'content' => $message,
            ])->json();
            Log::channel('evolution-messages')->info('Mensagem adicionada a thread com sucesso!');
        } catch (\Throwable $th) {
            Log::channel('evolution-messages')->warning('Erro ao adicionar a mensagem do próprio usuário a thread -> '. $th->getMessage());
        }
    }

    public function getMessageContent(AggregatedMessageUser $aggMsg)
    {
       return implode('; ' ,$aggMsg->messages->pluck('value')->toArray());
    }

    // Cria uma mensagem no chat específico
    public function createThreadMessage (Contact $contact, AggregatedMessageUser $aggMsg) {
        $company = $contact->company;
        $message = $this->getMessageContent($aggMsg);

        $response = $this->getCompanyClient($company)->post($this->url . 'threads/' . $contact->external_thread_id . '/messages', [
            'role' => 'user',
            'content' => $message,
        ])->json();

        $aggMsg->update(['step' => 2]);
        $aggMsg->messages()->update(['step' => 2]);

        #Log::info($response);
        Log::channel('evolution-messages')->warning('Enviado para a thread da OPENAI -> '. json_encode($response));

        $text = $this->runThread($contact);
        $aggMsg->update(['step' => 3]);
        $aggMsg->messages()->update(['step' => 3]);

        Log::channel('evolution-messages')->warning('Recebido da thread da OPENAI -> '.json_encode($response));

        $botMessage = Message::create([
            "contact_id"=>$contact->id,
            "company_id"=>$contact->company_id,
            "value"=>$text,
            "header_text"=>'',
            "footer_text"=>'',
            "buttons"=>"[]",
            "is_message_by_contact"=>false,
            "is_campign_messages"=>false,
            "status"=>1,
            "fb_message_id"=>null,
            "step" => 3,
            "ai_bot_has_replied" => 1,
            "aggregated_message_user_id" => $aggMsg->id
        ]);

        return $botMessage;
    }

    // Roda as mensagens do chat
    public function runThread (Contact $contact) {
        $company = $contact->getCompany();

        if(is_null($contact->external_thread_id)){
            $newThread = $this->createCompanyThread($contact->company);
            $contact->update(['external_thread_id'=> $newThread['id']]);
        }

        // Roda a thread com o modo stream (consiste em retornar todo o fluxo da run)
        $response = $this->getCompanyClient($company)->post('https://api.openai.com/v1/threads/'.$contact->external_thread_id.'/runs', [
            'assistant_id' => $company->openai_assistant_id,
            'stream' => true
        ]);

        return $this->getOpenAiResponseText($response, $contact, $company);
    }

    public function createVectorStore()
    {
        $response = $this->client->post($this->url . 'vector_stores', [
            'name' => 'Padrão'
        ])->json();

        return $response;
    }

    public function createVectorStoreFile($fileId, $vectorId)
    {
        $response = $this->client->withHeader('Content-Type', 'application/json')->post($this->url . 'vector_stores/' . $vectorId . '/files', [
            'file_id' => $fileId
        ])->json();

        return $response;
    }

    public function getThreadRunResponse($string){
        $string = explode('event:', $string);

        $stringAsJson = collect();
        foreach ($string as $key => $teste) {
            try {
                $data = explode('data:', $teste);
                if (strlen($teste) < 5){
                    continue;
                }

                $stringAsJson[$key] = [
                    'event' => trim($data[0]),
                    'data' => json_decode($data[1]),
                ];
            } catch (\Throwable $th) {
                return false;
            }
        }

        return $stringAsJson->where('event', 'thread.message.completed')->first();
    }

    public function getInstructions($assistant){
           return "\n\nVocê deve se comportar assim\n\n" .
            $assistant->behavior .
            "\n\nEssas são as suas instruções\n\n" .
            $assistant->instructions;
    }
}
