<?php

namespace App\Services\OpenAI;

use App\Enums\MessageStatus;
use App\Jobs\OpenAI\GetRunResponse;
use Illuminate\Support\Facades\Log;
use Modules\Contacts\Models\Contact;
use App\Models\AggregatedMessageUser;
use App\Services\OpenAI\ThreadService;
use App\Jobs\OpenAI\ProcessContacMessageWithAI;
use App\Jobs\SendEvolutionMessage;
use App\Services\MCP\MCPClient;
use Modules\Wpbox\Models\Message;

class ProcessMessageService
{
    private $threadService;

    public function __construct()
    {
        $this->threadService = new ThreadService();
    }

    public function getAggMessageContent(AggregatedMessageUser $aggMsg)
    {
        $text = "";
        foreach ($aggMsg->messages->pluck('value')->toArray() as $msg) {
            if(trim($msg) == ''){
                $msg = "Um arquivo de mídia foi enviado pelo usuário";
            }
            $text .= $msg . "; ";
        }

       return $text;
    }

    public function getRunText($string){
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

        $text = $stringAsJson->where('event', 'thread.message.completed')->first()['data']->content[0]->text->value;

        return $text;
    }

    public function addContactAggMsgToThread(Contact $contact, AggregatedMessageUser $aggMsg)
    {
        //Junta todas as mensagens em um lote para ser enviado a OpenAI
        $msg = $this->getAggMessageContent($aggMsg);

        $this->threadService->getContactThread($contact);
        $msgId = $this->threadService->addContactMsgToThread($contact, $msg, 'user');

        //Atualiza o status do step para 2 (Já adicionado a thread da OpenAI)
        $aggMsg->update(['step' => MessageStatus::IN_THREAD]);
        $aggMsg->messages()->update(['step' => MessageStatus::IN_THREAD, 'openai_msg_id' => $msgId]);

        ProcessContacMessageWithAI::dispatch($contact, $aggMsg);

        Log::channel('evolution-messages')->info('Mensagem '.$msgId.' agregada '. $aggMsg->id. ' do contato '.$contact->id.' adicionada a thread com sucesso');
    }

    public function getReponseFromAI(Contact $contact, AggregatedMessageUser $aggMsg)
    {
        $this->threadService->getContactThread($contact);
        $lastMessage = $aggMsg->lastMessage;

        if(!is_null($contact->user_id) || !$contact->company->status_ia){
            $aggMsg->update(['step' => MessageStatus::SENT, 'run_id' => '']);
            $aggMsg->messages()->update(['step' => MessageStatus::SENT]);
            return;
        }
        // try {
        //     // $openAiMessage = $this->threadService->getThreadMessageById($contact, $lastMessage);


        //     // if(!is_null($openAiMessage['run_id'])){
        //     //     $runId = $openAiMessage['run_id'];
        //     //     $messages = $this->threadService->listThreadMessagesByRunId($contact, 'run_71mW645KzCMFIf3PxYn0YirE');

        //     //     if(sizeof($messages) == 0){
        //     //         Log::channel('open-ai-runs')->warning('Nenhuma mensagem relacionada ao run ID '.$runId);
        //     //         throw new \Exception('Nenhuma mensagem relacionada ao run ID');
        //     //     }

        //     //     $runnedMessage = '';
        //     //     foreach($messages as $message){
        //     //         if($message['role'] == "assistant") {
        //     //            $runnedMessage = $message;
        //     //             break;
        //     //         }
        //     //     }

        //     //     if(trim($runnedMessage["content"]["text"]["value"]) == ''){
        //     //         Log::channel('open-ai-runs')->warning('Resposta vazia da IA encontrada no run ID '.$runId);
        //     //         throw new \Exception('Resposta vazia da IA encontrada no run ID');
        //     //     }

        //     //     $message = Message::find($runnedMessage["id"]);

        //     //     $aggMsg->update(['step' => MessageStatus::SCHEDULED, 'run_id' => $openAiMessage['run_id']]);
        //     //     $aggMsg->messages()->update(['step' => MessageStatus::SCHEDULED]);

        //     //     if(!is_null($message)){
        //     //         Log::channel('open-ai-runs')->info('Mensagem da run já registrada, atualizando AggregatedMessageUser '.$aggMsg->id.' com o run ID '.$runId);
        //     //         return ;
        //     //     }

        //     //     $text = $runnedMessage["content"][0]["text"]["value"];

        //     //     $message = Message::create([
        //     //         "contact_id"=>$contact->id,
        //     //         "company_id"=>$contact->company_id,
        //     //         "value"=>$text,
        //     //         "header_text"=>'',
        //     //         "footer_text"=>'',
        //     //         "buttons"=>"[]",
        //     //         "is_message_by_contact"=>false,
        //     //         "is_campign_messages"=>false,
        //     //         "status"=>0,
        //     //         "fb_message_id"=>null,
        //     //         "step" => MessageStatus::SCHEDULED,
        //     //         "ai_bot_has_replied" => 1,
        //     //         "message_type" => 1,
        //     //         "aggregated_message_user_id" => $aggMsg->id,
        //     //         "openai_msg_id" => $runnedMessage["id"]
        //     //     ]);

        //     //     SendEvolutionMessage::dispatch($aggMsg->gptMessage, $contact);
        //     //     Log::channel('open-ai-runs')->info('Mensagem da run não registrada, criando uma nova mensagem com o id '.$message->id.' com o run ID '.$runId);
        //     //     return;
        //     // }
        // } catch (\Throwable $th) {
        //     dump('vitao');
        //     Log::channel('open-ai-runs')->info('Mensagem não encotrada na thread '.$contact->id);

        // }

        $run = $this->threadService->runContactThread($contact);
        $aggMsg->run_id = $run['id'];
        $aggMsg->step = MessageStatus::WAITING_RUN;
        $aggMsg->save();
        GetRunResponse::dispatch($contact, $aggMsg);
    }

    public function createAndSendMessages($messages, $runId, $contact, $aggMsg){
        $messagesAgg = $aggMsg->messages->pluck('openai_msg_id')->toArray();

        if(in_array($messages['data'][0]['id'], $messagesAgg)){
        }

        $runMessage = ['id' => $messages['data'][0]['id'] ,'text' => $messages['data'][0]['content'][0]['text']['value']];

        $response = $this->sliceMessageInMessages($runMessage['text']);
        $aggMsg->update(['response_id' => $response['id']]);

        $msgs = $response['output'][0]['content'][0]['text'];

        $listMsgs = json_decode($msgs, true);
        $messagesToSend = [];

        foreach ($listMsgs['messages'] as $msg) {
            $message = Message::create([
                "contact_id"=>$contact->id,
                "company_id"=>$contact->company_id,
                "value"=>$msg['message'],
                "header_text"=>'',
                "footer_text"=>'',
                "buttons"=>"[]",
                "is_message_by_contact"=>false,
                "is_campign_messages"=>false,
                "status"=>0,
                "fb_message_id"=>null,
                "step" => MessageStatus::SCHEDULED,
                "ai_bot_has_replied" => 1,
                "message_type" => 1,
                "aggregated_message_user_id" => $aggMsg->id,
                "openai_msg_id" => $runMessage['id']
            ]);

            $messagesToSend[] = $message->id;
        }

        SendEvolutionMessage::dispatch($messagesToSend, $contact);
    }

    public function sliceInstructions()
    {
        return "## OBJETIVO
Seu objetivo é apenas dividir uma mensagem grande em mensagens menores, como uma pessoa dividiria um texto grande ao mandar mensagens no WhatsApp.

## COMPORTAMENTO
- Não responda às mensagens.
- Mantenha o conteúdo total e original da mensagem.
- Divida a mensagem fornecida em mensagens menores, como blocos de frases ou trechos curtos.
- Use apenas pontos finais (.) para encerrar frases. Nunca use vírgulas (,) como final de frase.

## FORMATAÇÃO
- Cada nova mensagem deve começar com a primeira palavra iniciada com letra maiúscula.
- As demais palavras da frase devem manter a capitalização original do texto. Não use letra maiúscula em todas as palavras.
- Não adicione, remova ou reescreva palavras do conteúdo original.

## IMPORTANTE
As mensagens menores devem manter a integridade total do conteúdo fornecido, sem perdas ou acréscimos de informação.";
    }

    public function sliceMessageInMessages($message)
    {
        return (new ResponseService)->createResponse($this->sliceInstructions(), $message);
    }
}
