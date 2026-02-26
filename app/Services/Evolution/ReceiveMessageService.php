<?php

namespace App\Services\Evolution;

use App\Enums\ContactPhoneTypesEnum;
use App\Enums\KanbanListStatus;
use App\Enums\MessageStatus;
use App\Enums\TagType;
use App\Helpers\OpenAiHelper;
use App\Models\User;
use App\Models\Config;
use App\Models\Company;
use App\Jobs\HandleOpenAiMessage;
use App\Jobs\OpenAI\SendContactAggMessageToThread;
use Modules\Wpbox\Models\Message;
use Illuminate\Support\Facades\Log;
use App\Models\AggregatedMessageUser;
use App\Models\ContactsTags;
use App\Models\EstablishmentAgenda;
use App\Models\KanbanList;
use App\Models\KanbanTask;
use App\Models\Tag;
use Carbon\Carbon;
use Google\Service\AIPlatformNotebooks\Instance;
use Modules\Contacts\Models\Contact;
use Illuminate\Support\Facades\Auth;
use Modules\Wpbox\Events\ContactReplies;
use Modules\Wpbox\Events\Chatlistchange;
use Laravel\Sanctum\PersonalAccessToken;
use App\Enums\EvolutionVersions;
use Illuminate\Support\Facades\Http;
use App\Services\Integration\ContactIntegrationService;
use App\Enums\IntegrationClinicaRyka;
use App\Models\ContactPhones;
use App\Services\Integration\ActionIntegrationService;
use App\Services\Integration\JwtIntegrationService;
use App\Services\Integration\TagIntegrationService;
use App\Services\KanbanHistory\KanbanHistoryService;
use App\Services\Pipedrive\PipedriveService;
use App\Services\Plan\PlanLimitService;

class ReceiveMessageService
{

    private function trimString($str, $maxLength)
    {
        if (mb_strlen($str) <= $maxLength) {
            return $str;
        } else {
            $trimmed = mb_substr($str, 0, $maxLength);
            $lastSpaceIndex = mb_strrpos($trimmed, ' ');

            if ($lastSpaceIndex !== false) {
                return mb_substr($trimmed, 0, $lastSpaceIndex) . '...';
            } else {
                return $trimmed . '...';
            }
        }
    }

    public function getCompany()
    {
        if (! auth()->user()->hasRole('owner') && ! auth()->user()->hasRole('staff')) {
            return null;
        }

        //If the owner hasn't set auth()->user()->company_id set it now
        if (auth()->user()->hasRole('owner')) {
            if (auth()->user()->company_id == null) {
                auth()->user()->company_id = Company::where('user_id', auth()->user()->id)->first()->id;
                auth()->user()->update();
            }
            //Get company for currerntly logged in user
            $company = Company::where('user_id', auth()->user()->id)->first();
            if ($company == null) {
                //There is error, company is not found, or removed
                auth()->logout();
                abort(403);
            }

            return Company::where('user_id', auth()->user()->id)->first();
        } else {
            //Staff
            return Company::findOrFail(auth()->user()->company_id);
        }
    }

    private function getAndValidateRequestToken($requestToken)
    {
        //Valida se o token não é nulo
        if (is_null($requestToken)) {
            Log::channel('evolution-messages')->warning('Webhook sem token');
            throw new \Exception('É necessário informar um token');
        }

        //Loga o token da mensagem recebida pra saber de qual webhook veio
        Log::channel('evolution-messages')->info('Webhook recebido token -> ' . $requestToken);

        //Busca o registro do token na tabela de tokens
        $token = PersonalAccessToken::findToken($requestToken);

        //Se caso não encontrar o token dispara um erro para ser pego no controller
        if (!$token) {
            Log::channel('evolution-messages')->warning('Webhook inválido token -> ' . $requestToken);
            throw new \Exception('Token inválido');
        }

        return $token;
    }

    private function getCompanyToken(PersonalAccessToken $token, $apikey)
    {
        //Busca o usuário responsável do token
        try {
            $user = User::findOrFail($token->tokenable_id);
            Auth::login($user);
        } catch (\Throwable $th) {
            Log::channel('evolution-messages')->warning('Não foi possível encontrar o usuário responsável pelo token -> ' . $token);
            throw new \Exception('Não foi possível encontrar o usuário responsável pelo token');
        }

        //Valida se o usuário responsável é admin
        if ($user->hasRole('admin')) {

            //Procura a companhia baseado na chave de api do evolution
            $company_id = Config::where('value', $apikey)->first()->model_id;

            //Busca a companhia do admin
            try {
                $company = Company::findOrFail($company_id);
            } catch (\Throwable $th) {
                Log::channel('evolution-messages')->warning('Não foi possível encontrar a companhia pelo token -> ' . $token);
                throw new \Exception('Não foi possível encontrar a sua companhia');
            }
        } else {
            //Busca a companhia do usuário que não é admin ("$this->getCompany()" é referente a um método do controller)
            $company = $this->getCompany();
        }

        return $company;
    }

    private function getMessageText($type, $value)
    {
        if (($type == "conversation" || $type == "extendedTextMessage" || $type == "audioMessage")) {

            if (isset($value['message']['conversation'])) {
                return $value['message']['conversation'];
            }

            if (isset($value['message']['speechToText'])) {
                return $value['message']['speechToText'];
            }

            return $value['message']['extendedTextMessage']['text'];
        }

        return null;
    }

    private function getOriginalMessage($value){

        if(is_null($value)){
            return null;
        }

        $companyId = session('company_id');
            $originalMessageText = $value['conversation'];
            $originalMessage = Message::where('company_id', $companyId)
                ->where('value', 'like', '%' . $originalMessageText . '%')
                ->orderBy('created_at', 'desc')
                ->first();

            return $originalMessage->id ?? null;

    }

    private function getMessageInfos($data, $transcription)
    {
        $value = $data->data;
        $textMessage = $transcription;

        $originalMessage = $this->getOriginalMessage($value['contextInfo']['quotedMessage'] ?? null);
        if (is_null($transcription)) {
            $textMessage = $this->getMessageText($value['messageType'], $value);
        }

        $isLid = (isset($value['key']['addressingMode']) && $value['key']['addressingMode'] == 'lid');

        if(!isset($value['key']['addressingMode']) && str_contains($value['key']['remoteJid'], "@lid"))
        {
            return [
                "phone" => $value['key']['remoteJid'],
                "type" => $value['messageType'] ?? null,
                "name" => $value['pushName'] ?? null,
                "status" => $value['key']['fromMe'] ?? null,
                "messageID" => $value['key']['id'] ?? null,
                "textMessage" => $textMessage ?? null,
                "lid" => $value['key']['remoteJid'] ?? null,
                "reply_id"=> $originalMessage ?? null
            ];
        }

        if ($isLid) {
            return [
                "phone" => $value['key']['remoteJidAlt'],
                "type" => $value['messageType'] ?? null,
                "name" => $value['pushName'] ?? null,
                "status" => $value['key']['fromMe'] ?? null,
                "messageID" => $value['key']['id'] ?? null,
                "textMessage" => $textMessage ?? null,
                "lid" => $value['key']['remoteJid'] ?? null,
                "reply_id"=> $originalMessage ?? null
            ];
        }

        if(!$isLid) {
            return [
                "phone" => $value['key']['remoteJid'],
                "type" => $value['messageType'],
                "name" => $value['pushName'],
                "status" => $value['key']['fromMe'],
                "messageID" => $value['key']['id'],
                "textMessage" => $textMessage,
                "lid" => $value['key']['remoteJidAlt'] ?? null,
                "reply_id"=> $originalMessage ?? null
            ];
        }
    }

    private function isBlacklisted($phone, $company)
    {
        $blacklist = $company->getConfig('black_listed_phone_numbers', "");
        if (strlen($blacklist) > 5) {
            $blacklist = explode(",", $blacklist);

            if (in_array($phone, $blacklist)) {
                Log::channel('evolution-messages')->warning('Número na blacklist -> ' . $phone);
                throw new \Exception('Número na blacklist');
            }
        }
    }

    public function lastMessagesDiff($message, $contact){
        $lastMessage = Message::where('contact_id', $contact->id)
        ->where('is_message_by_contact', 0)->orderBy('created_at', 'desc')->first();

        $company = Company::find($contact->company_id);

        if ($lastMessage) {
            $diff = $message->created_at->diffInMinutes($lastMessage->created_at);
            $diff = $diff + $contact->time_response;
            $contact->update(['time_response' => $diff]);

            $avg = $contact->time_response / AggregatedMessageUser::where('contact_id', $contact->id)->count();

            if($avg > 0){
                $tags = Tag::where('company_id', $contact->company_id)->where('type', TagType::ACELERATION)->get();

                if($avg > 0){
                    $tags = Tag::where('company_id', $contact->company_id)
                        ->where('type', TagType::ACELERATION)
                        ->get();

                    if ($tags) {
                        // Define os limites das classificações
                        if ($avg <= 5) {
                            $tagName = 'RÁPIDO';
                        } elseif ($avg <= 30) {
                            $tagName = 'MÉDIO';
                        } else {
                            $tagName = 'LENTO';
                        }

                        // Busca a tag correspondente
                        $tag = $tags->firstWhere('name', $tagName);

                        // Verifica se a tag foi encontrada e se é rapida
                        if ($tag && $tagName == 'RÁPIDO') {
                            // Encontra o ID da Tag 'Respondeu
                           $reponse = Tag::where('company_id', $contact->company_id)
                            ->where('type', TagType::ACTION_SIGNAL)->where('name', 'RESPONDEU')->pluck('id')->first();

                            if ($reponse) {
                                // Verifica se o contato ja possui a tag 'Respondeu'
                                $exists = ContactsTags::where('contact_id', $contact->id)
                                    ->where('tag_id', $reponse)
                                    ->exists();

                                if ($exists) {
                                    return;
                                }

                                // Adiciona a tag 'Respondeu' ao contato se não tiver
                                ContactsTags::create([
                                    "contact_id" => $contact->id,
                                    "tag_id" => $reponse
                                ]);

                                $tagRespondeu = Tag::where('id', $reponse);

                                if($company->integration_clinica_ryka == IntegrationClinicaRyka::INTEGRATED && (is_null($tagRespondeu->clinica_ryka_id) && $contact->clinica_ryka_id)) {
                                    (new TagIntegrationService)->CreateTagAndAssignTagToContact($tagRespondeu, $contact, $company);
                                }

                                if(($company->integration_clinica_ryka == IntegrationClinicaRyka::INTEGRATED)
                                &&
                                $tagRespondeu->clinica_ryka_id && $contact->clinica_ryka_id)
                                {
                                    (new TagIntegrationService)->integrationAssignTagToContact($tagRespondeu, $contact, $company);
                                }
                            }
                        }

                        if ($tag) {
                            $existing = ContactsTags::where('contact_id', $contact->id)
                                ->where('tag_id', $tag->id)
                                ->first();

                            if ($existing) {
                                return;
                            }

                            ContactsTags::where('contact_id', $contact->id)
                            ->whereHas('tag', function ($query) use ($tag) {
                                $query->where('replaceable', 1)
                                    ->where('type', TagType::ACELERATION);
                            })
                            ->delete();

                            ContactsTags::create([
                                "contact_id" => $contact->id,
                                "tag_id" => $tag->id
                            ]);

                            if($company->integration_clinica_ryka == IntegrationClinicaRyka::INTEGRATED && (is_null($tag->clinica_ryka_id) && $contact->clinica_ryka_id)) {
                                (new TagIntegrationService)->CreateTagAndAssignTagToContact($tag, $contact, $company);
                            }

                            if(($company->integration_clinica_ryka == IntegrationClinicaRyka::INTEGRATED)
                            &&
                            $tag->clinica_ryka_id && $contact->clinica_ryka_id)
                            {
                                (new TagIntegrationService)->integrationAssignTagToContact($tag, $contact, $company);
                            }
                        }
                    }
                }
            }

        }
    }

    //Adiciona a mensagem a lista de mensagens a serem enviadas
    private function appendQueueTextMessage($contact, $message)
    {
        Log::channel('evolution-messages')->info('Mensagem adicionada na fila');
        //Cria e adiciona na fila caso não houver uma "Mensagem agregada"
        $aggMsg = AggregatedMessageUser::where('contact_id', $contact->id)->where('step', MessageStatus::RECEIVED)
            ->firstOr(function () use ($contact, $message) {
                $agg = AggregatedMessageUser::create([
                    'contact_id' => $contact->id,
                    'step' => MessageStatus::RECEIVED
                ]);

                try {
                    $this->lastMessagesDiff($message, $contact);
                    Log::channel('assign_tag')->info('Tag de Aceleração atribuida ao contato -> ' . $contact->id);
                } catch (\Throwable $th) {
                    Log::channel('assign_tag')->warning('Houve um erro ao atribuir tag de aceleração ao contato ' . ' -> contato ' . $contact->id . ' -> erro ' . $th->getMessage());
                }
                SendContactAggMessageToThread::dispatch($contact, $agg)->delay(now()->addSeconds(20));

                #HandleOpenAiMessage::dispatch($contact, $agg)->delay(now()->addSeconds(20));
                return $agg;
            });

        //Vincula a um "AggregatedMessageUser" (Um lote de mensagens)
        $message->update(['aggregated_message_user_id' => $aggMsg->id]);
    }

    private function queueTextMessage($contact, $text, $messageID, $media = null, $originalMessage = null)
    {
        //Checa se a mensagem já foi enviada
        if ($messageID) {
            $message = Message::where('fb_message_id', $messageID)->first();

            if ($message) {
                return $message;
            }
        }
        //Cria a mensagem no banco
        $messageToBeSend = Message::create([
            "contact_id" => $contact->id,
            "company_id" => $contact->company_id,
            "value" => !$media ? $text : ($media['type'] === 'audioMessage' ? $text : ""),
            "header_image" => $media && $media['type'] == 'imageMessage' ? $media['url'] : "",
            "header_document" => $media && $media['type'] == 'documentMessage' ? $media['url'] : "",
            "header_video" => $media && $media['type'] == 'videoMessage' ? $media['url'] : "",
            "header_audio" => $media && $media['type'] == 'audioMessage' ? $media['url'] : "",
            "header_location" => "",
            "is_message_by_contact" => true,
            "is_campign_messages" => false,
            "status" => 1,
            "buttons" => "[]",
            "components" => "",
            "fb_message_id" => $messageID,
            'step' => MessageStatus::RECEIVED,
            'reply_to_message_id' => $originalMessage
        ]);

        //Atualiza o contato
        $setReadMessage = Contact::find($contact->id);
        $setReadMessage->update(['read_message' => 0]);

        Log::channel('evolution-messages')->info('Mensagem criada ' . $messageToBeSend->id);

        $this->createTag($messageToBeSend);

        //Atualiza a ultima mensagem do contato
        $contact->has_chat = true;
        $contact->last_reply_at = now();
        $contact->last_client_reply_at = now();
        $contact->is_last_message_by_contact = true;
        $contact->last_message = $this->trimString($text, 40);
        $contact->update();

        //Enfilera o envio de mensagens para a OpenAI
        $this->appendQueueTextMessage($contact, $messageToBeSend);

        //Notifica a aplicação
        event(new ContactReplies(auth()->user(), $messageToBeSend, $contact));
        event(new Chatlistchange($contact->id, $contact->company_id));

        return $messageToBeSend;
    }

    private function saveUserWppMessage($contact, $text, $messageID, $media = null)
    {
        //Checa se a mensagem já foi enviada
        if ($messageID) {
            $message = Message::where('fb_message_id', $messageID)->first();

            if ($message) {
                return $message;
            }
        }

        //Cria a mensagem no banco
        $messageToBeSend = Message::create([
            "contact_id" => $contact->id,
            "company_id" => $contact->company_id,
            "value" => !$media ? $text : ($media['type'] === 'audioMessage' ? $text : ""),
            "header_image" => $media && $media['type'] == 'imageMessage' ? $media['url'] : "",
            "header_document" => $media && $media['type'] == 'documentMessage' ? $media['url'] : "",
            "header_video" => $media && $media['type'] == 'videoMessage' ? $media['url'] : "",
            "header_audio" => $media && $media['type'] == 'audioMessage' ? $media['url'] : "",
            "header_location" => "",
            "is_message_by_contact" => false,
            "is_campign_messages" => false,
            "status" => 1,
            "buttons" => "[]",
            "components" => "",
            "message_type" => 3,
            "fb_message_id" => $messageID,
            'step' => MessageStatus::SENT
        ]);

        (new OpenAiHelper)->addThreadMessage($text, $contact, 'assistant');

        //Atualiza a ultima mensagem do contato
        $company = $contact->getCompany();
        $user = $company->users->first();

        $contact->has_chat = true;
        $contact->last_reply_at = now();
        $contact->last_client_reply_at = now();
        $contact->is_last_message_by_contact = true;
        $contact->last_message = $this->trimString($text, 40);
        $contact->resolved_chat = 0;
        if ($company->campaign_module == false) {
            $contact->user_id = $user->id;
        }

        $contact->update();

        //Notifica a aplicação
        #event(new ContactReplies(auth()->user(), $messageToBeSend, $contact));
        event(new Chatlistchange($contact->id, $contact->company_id));

        return $messageToBeSend;
    }

    public function createTag(Message $message)
    {
        $contactId = $message->contact_id;
        $countMessage = Message::where('contact_id', $contactId)->count();
        if ($countMessage == 1) {
            try {
                $tag = Tag::where('company_id', $message->company_id)
                    ->whereRaw('? LIKE CONCAT("%", keyword, "%")', [$message->value])
                    ->first();
                Log::channel('assign_tag')->info('Achou a tag -> ' . $tag->id);
                $transferred_to = null;
                if ($tag->distribution_automatic == true) {
                    Log::channel('assign_tag')->info('Distribui automaticamente pela tag -> ' . $tag->id);
                    $transferred_to = (new ReceiveMessageService)->tagContactUser($tag->users->pluck('pivot.user_id')->toArray());
                }

                $contact = Contact::find($contactId);
                $contact->transferred_to = $transferred_to;
                $contact->user_id = $tag->ia_checked == true ? null : $transferred_to; // se for ia, nao atribui
                $contact->save();

                if ($tag) {
                    $exists = ContactsTags::where('contact_id', $contactId)
                        ->where('tag_id', $tag->id)
                        ->exists();

                    if (!$exists) {
                        $contactTag = ContactsTags::create([
                            "contact_id" => $contactId,
                            "tag_id" => $tag->id
                        ]);
                        Log::channel('assign_tag')->info('Tag criada -> ' . $contactTag->id);
                    }
                }
                else {
                    Log::channel('assign_tag')->info('Nenhuma tag encontrada -> ' . $message->id);
                }


            } catch (\Throwable $th) {
                Log::channel('assign_tag')->warning('Erro ao criar tags');
            }
        }
    }

    public function blockIa(Contact $contact)
    {
        // Busca as mensagens do dia
        $messages = Message::where('contact_id', $contact->id)
            ->whereDate('created_at', Carbon::today())
            ->where('is_message_by_contact', true)
            ->get();

        // Se houver mais de 100 mensagens no dia, bloqueia o IA
        if ($messages->count() > 100) {

            try {
                $userId = $contact->company->user->id;
                $contact->update(['user_id' => $userId]);
                Log::channel('evolution-messages')->info('Recebimento de mensagens IA bloqueado para o contato, passou de 100 mensagens no dia -> ' . $contact->id);
            } catch (\Throwable $th) {
                Log::channel('evolution-messages')->warning('Erro ao bloquear o recebimento de mensagens IA para o contato -> ' . $contact->id);
            }
        }
    }

    public function blockIaExpired(Company $company)
    {
        // Pega o dia de expiração da assinatura da empresa, se existir
        $ends_at = $company->user->subscription->ends_at ?? null;

        if (
            // Verifica se:
            // 1. A assinatura existe ($ends_at não é null)
            // 2. A assinatura ainda está válida, considerando uma "carência" de 7 dias após o término
            ($ends_at != null && $ends_at->addDays(7) > now())

            // OU

            // 3. O usuário ainda está dentro do período de teste gratuito (TRIAL_PERIOD_DAYS) + 7 dias de carência
            || $company->user->created_at->addDays(env('TRIAL_PERIOD_DAYS'))->addDays(7) > now()
        ) {
            // Se qualquer uma das condições acima for verdadeira, a função retorna e nada acontece
            return;
        }

        // Se nenhuma das condições foi satisfeita (assinatura expirada e período de carência encerrado),
        // então a instância da empresa será deslogada/inativada
        (new InstanceService)->logoutInstance($company);
    }

    public function saveContactIntegration(Contact $contact, $message, Company $company) {
        try{
            $name = $contact->name;
            $phone = $contact->phone;
            $clinicIdClinicaRyka = $company->clinic_id_clinica_ryka;
            $userIdClinicaRyka = $company->user_id_clinica_ryka;
            $jwtToken = $jwtToken = (new JwtIntegrationService)->generateJwtTokenIntegration($company);
            $clinicaRykaId = (new ContactIntegrationService)->createContactWithActionIntegration($name, $phone, $message, $clinicIdClinicaRyka, $userIdClinicaRyka, $jwtToken);
            $contact->clinica_ryka_id = $clinicaRykaId ?? null;
            $contact->save();
            Log::channel('integration-clinica-ryka')->info('Contato '.$contact->id.' integrado com sucesso!');
        }catch(\Throwable $th) {
            Log::channel('integration-clinica-ryka')->warning('Erro ao integrar o contato ' .$contact->id. ' -> ' . $th->getMessage());
        }
    }

    public function updateContactIntegration(Contact $contact, Company $company) {
        try{
            $name = $contact->name;
            $contactIdClinicaRyka = $contact->clinica_ryka_id;
            $jwtToken = $jwtToken = (new JwtIntegrationService)->generateJwtTokenIntegration($company);
            $clinicaRykaId = (new ContactIntegrationService)->updateContactIntegration($name, $contactIdClinicaRyka, $jwtToken);
            Log::channel('integration-clinica-ryka')->info('Contato '.$contact->id.' atualizado na integraçaõ com sucesso!');
        }catch(\Throwable $th) {
            Log::channel('integration-clinica-ryka')->warning('Erro ao atualizar o contato ' .$contact->id. ' na integração: ' . $th->getMessage());
        }
    }

    public function queueReceivedMessage($data, $token, $transcription = null, $media = null)
    {
        //Busca e valida o token recebido na request
        $token = $this->getAndValidateRequestToken($token);
        $apikey = $data->apikey;

        //Busca a companhia pelo token
        $company = $this->getCompanyToken($token, $apikey);

        //Pega os dados da mensagem recebidos na request
        $messageInfo = $this->getMessageInfos($data, $transcription);

        // Pega o id da mensagem original
        $reply_id = $messageInfo['reply_id'] ?? null;

        //Checa se o telefone está na blacklist
        $this->isBlacklisted($messageInfo['phone'], $company);

        $contact = null;

        if(!is_null($messageInfo['lid'])){
            $contact = Contact::where('lid', $messageInfo['lid'])->first();

            if(!is_null($contact)){
                if($messageInfo['phone'] != $contact->phone){
                    $contact->update([
                        'phone' => $messageInfo['phone']
                    ]);
                }
            }
        }

        if(is_null($contact)){
            $contact = Contact::where('phone', $messageInfo['phone'])
                ->firstOr(function () use ($messageInfo, $company) {
                    $name = $messageInfo['name'];


                    if (trim($name) === '') {
                        $name = "Não Informado";
                    }

                    if (!empty($messageInfo['status'])) {
                        $name = "Importado WPP";
                    }

                    $transferred_to = null;
                    if ($company->leads_distribution == true) {
                       $transferred_to = $this->vertifyContactUser();
                    }
                    
                    $phoneRequest = preg_replace('/\D/', '', $messageInfo['phone']);

                    $existingContactOficial = Contact::where('phone', 'like', '%' . $phoneRequest . '%')
                    ->where('is_oficial', 1)->first();

                    if ($existingContactOficial) {
                        $existingContactOficial->update([
                            'is_oficial' => 0,
                            'phone' => $messageInfo['phone']
                        ]);
                    } 

                    $limitContact = new PlanLimitService;
                    $limitContact = $limitContact->getUsage('contacts');

                    if (!$limitContact['can_create']) {
                        return response()->json([
                            'message' => $limitContact['message']
                        ], 400);
                    }

                    if (!$existingContactOficial ) {

                        $contact = Contact::create([
                            'name' => $name,
                            'phone' => $messageInfo['phone'],
                            'avatar' => '',
                            'company_id' => $company->id,
                            'has_chat' => true,
                            'created_at' => now(),
                            'updated_at' => now(),
                            'last_support_reply_at' => null,
                            'last_reply_at' => now(),
                            'last_message' => '',
                            'is_last_message_by_contact' => true,
                            'lid' => $messageInfo['lid'] ?? null,
                            'transferred_to' => $transferred_to
                        ]);



                        ContactPhones::create([
                            'contact_id' => $contact->id,
                            'phone' => edittelefone(strstr($messageInfo['phone'] , "@", true)),
                            'type' => ContactPhoneTypesEnum::WHATSAPP
                        ]);

                        Log::channel('evolution-messages')->info('Contato criado', [
                            'contact_id' => $contact->id,
                            'phone' => $messageInfo['phone'],
                            'lid' => $messageInfo['lid'] ?? null,
                        ]);

                        return $contact;
                    }
                    
                });


            if(is_null($contact->lid) && !is_null($messageInfo['lid'])){
                $contact->update([
                    'lid' => $messageInfo['lid']
                ]);
            }
        }

        // Integração de contatos com o Clinica Ryka
        if($company->integration_clinica_ryka == IntegrationClinicaRyka::INTEGRATED && is_null($contact->clinica_ryka_id)) {
            $this->saveContactIntegration($contact, $messageInfo['textMessage'], $company);
        }

        try {
            $this->blockIa($contact);
            $this->blockIaExpired($company);
        } catch (\Throwable $th) {
            Log::channel('evolution-messages')->warning('Erro ao travar uma IA');
        }

        if ($media && $media['type'] != 'audioMessage') {
            // Quando for alguma mídia, informa na thread que foi mídia ao invés de mandar a imagem
            $messageInfo['textMessage'] = "Mídia recebida";
        } elseif (is_null($messageInfo['textMessage'])) {
            Log::channel('evolution-messages')->info('Mensagem com tipo não suportado');
            return;
        }

        //Valida se a mensagem não é nula ou é do próprio dono do número pelo whatsapp
        if ($messageInfo['status']) {
            Log::channel('evolution-messages')->info('Mensagem do próprio usuário usando o whatsapp');
            $this->saveUserWppMessage($contact, $messageInfo['textMessage'], $messageInfo['messageID'], $media);
            return;
        }

        if (trim($messageInfo['name']) != '') {
            if (trim($contact->name) == 'Importado WPP' || trim($contact->name) == 'Não Informado') {
                $contact->update(['name' => $messageInfo['name']]);

                if($company->integration_clinica_ryka == IntegrationClinicaRyka::INTEGRATED && !is_null($contact->clinica_ryka_id)) {
                    $this->updateContactIntegration($contact, $company);
                }
            }
        }

        $existingAppointment = $contact->appointments->first();
        if ($existingAppointment == null) {
            $contact->update(['resolved_chat' => 0]);
        }

        //Realiza o enfileramento da mensagem
        $msg = $this->queueTextMessage($contact, $messageInfo['textMessage'], $messageInfo['messageID'], $media, $reply_id );
        try {
            // Cria o card no kanban (ou busca o existente)
            $task = KanbanTask::where('contact_id', $contact->id)
                ->firstOr(function () use ($contact, $company) {
                    return KanbanTask::create([
                        'contact_id' => $contact->id,
                        'order' => $contact->id,
                        'color' => 'primary',
                        'list_id' => KanbanListStatus::MESSAGES,
                        'user_id' => $company->id,
                    ]);
                });

            if (sizeof($contact->messages) >= 2 && $task->list_id == KanbanListStatus::MESSAGES->value) {
                $previousListId = $task->list_id;
                $nextListId = KanbanListStatus::CONVERSATIONS->value;

                $company = $company ?? $task->company;

                $previousKanbanList = KanbanList::findOrFail($previousListId);
                $nextKanbanList = KanbanList::findOrFail($nextListId);

                $task->update(['list_id' => $nextListId]);

                (new KanbanHistoryService())->createHistory(
                    $contact->id,
                    $company->id,
                    $previousKanbanList,
                    $nextKanbanList
                );

                if($company->integration_clinica_ryka == IntegrationClinicaRyka::INTEGRATED &&
                !is_null($contact->clinica_ryka_id)) {
                    (new ActionIntegrationService)->updateActionContactIntegration($contact, KanbanListStatus::CONVERSATIONS);
                }
            }
        } catch (\Throwable $th) {
            // Certifique-se de que $msg está definido neste escopo se você for usá-lo,
            // caso contrário, remova ou defina-o antes.
            Log::channel('kanban-task')->warning('Houve um erro ao criar um kanban task para o contato ' . $contact->id . ' mensagem ->' . $msg->id . ' - ' . $th->getMessage());
        }
    }

    public function vertifyContactUser()
    {
        $allUsers = User::where('company_id', session('company_id'))
            ->whereNull('document')
            ->pluck('id');

        $assignedCounts = Contact::select('transferred_to', \DB::raw('COUNT(*) as total'))
        ->whereNotNull('transferred_to')
        ->groupBy('transferred_to')
        ->pluck('total', 'transferred_to');

        $unassignedUsers = $allUsers->diff($assignedCounts->keys());

        if ($unassignedUsers->isNotEmpty()) {
        $userId = $unassignedUsers->first();
        } else {
            $userId = $assignedCounts->sort()->keys()->first();
        }

        return $userId;
    }

    public function tagContactUser($users)
    {
        $allUsers = User::
            whereNull('document')
            ->whereIn('id', $users)
            ->pluck('id');

        $assignedCounts = Contact::select('transferred_to', \DB::raw('COUNT(*) as total'))
        ->whereNotNull('transferred_to')
        ->groupBy('transferred_to')
        ->pluck('total', 'transferred_to');

        $unassignedUsers = $allUsers->diff($assignedCounts->keys());

        if ($unassignedUsers->isNotEmpty()) {
        $userId = $unassignedUsers->first();
        } else {
            $userId = $assignedCounts->sort()->keys()->first();
        }

        Log::channel('assign_tag')->info('Users recebidos: ' . json_encode($users));
        Log::channel('assign_tag')->info('Users filtrados: ' . json_encode($allUsers->toArray()));
        Log::channel('assign_tag')->info('Users n..o atribu..dos: ' . json_encode($unassignedUsers->toArray()));

        return $userId;
    }


    

}
