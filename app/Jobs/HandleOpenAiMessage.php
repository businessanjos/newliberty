<?php

namespace App\Jobs;

use DateTime;
use App\Helpers\OpenAiHelper;
use Illuminate\Bus\Queueable;
use Modules\Wpbox\Traits\Whatsapp;
use Illuminate\Support\Facades\Log;
use App\Models\AggregatedMessageUser;
use Modules\Contacts\Models\Contact;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Modules\Wpbox\Models\Message;

class HandleOpenAiMessage implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, Whatsapp;

    public $tries = 10;
    public $contact;
    public $aggMsg;

    public function __construct(Contact $contact, AggregatedMessageUser $aggMsg)
    {
        $this->contact = $contact;
        $this->aggMsg = $aggMsg;

        if(env('APP_ENV') == "production") {
            $this->onConnection('sqs');
        }

        if(env('APP_ENV') == "local") {
            $this->onConnection('sqs-dev');
        }

    }

    public function handle(): void
    {
        //Deleta a mensagem agregada e retira o id das mensagens que iriam ser concatenadas no envio
        //Isso acontece caso um usuário assuma a conversa no meio da troca de mensagens com a IA
        if(!is_null($this->contact->user_id)){
            $openaiHelper = new OpenAiHelper();
            $text = $openaiHelper->getMessageContent($this->aggMsg);
            $openaiHelper->addThreadMessage($text, $this->contact, 'user');
            Message::where('aggregated_message_user_id' , $this->aggMsg->id)->update(['aggregated_message_user_id' => null]);
            $this->aggMsg->delete();
            return;
        }

        //Valida se a mensagem já não foi enviada ou se já foi processada pela IA
        if($this->aggMsg->step != 3 && $this->aggMsg->step != 4){
            (new OpenAiHelper)->createThreadMessage($this->contact, $this->aggMsg);
        }

        //Faz o mesmo processo do inicio
        //Isso é necessário novamente, pois a chamada do chatGPT pode ser demorada
        //E nessa demora um usuário pode assumir a conversa e acabar respondendo junto com a IA
        if(!is_null($this->contact->user_id)){
            $this->aggMsg->gptMessage->delete();
            Message::where('aggregated_message_user_id' , $this->aggMsg->id)->update(['aggregated_message_user_id' => null]);
            $this->aggMsg->delete();
            return;
        }

        SendEvolutionMessage::dispatch($this->aggMsg->gptMessage, $this->contact);
    }
}
