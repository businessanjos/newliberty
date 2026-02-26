<?php

namespace Modules\Wpbox\Traits;

use App\Enums\ContactPhoneTypesEnum;
use App\Enums\IntegrationClinicaRyka;
use App\Enums\KanbanListStatus;
use App\Enums\MessageStatus;
use App\Helpers\OpenAiHelper;
use App\Http\Requests\ReceiveSentMessageRequest;
use App\Http\Requests\SaveContactRequest;
use App\Http\Requests\SaveMessageRequest;
use App\Models\AggregatedMessageUser;
use App\Models\Company;
use App\Models\Config;
use App\Models\ContactCustomFieldValue;
use App\Models\ContactPhones;
use App\Models\ContactsTags;
use App\Models\KanbanBoard;
use App\Models\KanbanList;
use App\Models\KanbanTask;
use App\Models\Tag;
use Modules\Wpbox\Models\Message;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http;
use Laravel\Sanctum\PersonalAccessToken;
use Illuminate\Http\Request;
use Modules\Contacts\Models\Contact;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\WebhooksMeta;
use App\Services\Contacts\ContactService;
use App\Services\Evolution\ReceiveMessageService;
use App\Services\Integration\ActionIntegrationService;
use App\Services\KanbanHistory\KanbanHistoryService;
use App\Services\Messages\MessageService;
use App\Services\Meta\TemplateCategoryService;
use App\Services\Meta\TemplateService;
use App\Services\Meta\TemplateStatusService;
use App\Services\OpenAI\AudioService;
use FFMpeg\FFMpeg;
use Illuminate\Support\Facades\Log;
use Modules\Wpbox\Events\Chatlistchange;
use Modules\Wpbox\Models\Campaign;
use Modules\Wpbox\Models\Template;
use FFMpeg\Format\Audio\Mp3;
use Str;
use Tymon\JWTAuth\JWT;

trait Whatsapp
{

    public static $facebookAPI = 'https://graph.facebook.com/v23.0/';

    private function getToken(Company $company = null)
    {
        if ($company == null) {
            $company = $this->getCompany();
        }
        return $company->getConfig('meta_access_token', '');
    }

    private function getPhoneID(Company $company = null)
    {
        if ($company == null) {
            $company = $this->getCompany();
        }
        return $company->getConfig('whatsapp_phone_number_id', '');
    }

    private function getAccountID(Company $company = null)
    {
        if ($company == null) {
            $company = $this->getCompany();
        }
        return $company->getConfig('whatsapp_business_account_id', '');
    }

    private function sendCampaignMessageToWhatsApp(Message $message)
    {

        //We need data per company
        $company = null;
        try {
            $company = $message->campaign->company;
            $message->contact->phone;
        } catch (\Throwable $th) {
            $message->error = "The company or contact is not found";
            $message->status = 1;
            $message->update();
        }

        if ($company) {
            $url = self::$facebookAPI . $this->getPhoneID($company) . '/messages';
            $accessToken = $this->getToken($company);
            try {
                $response = Http::withHeaders([
                    'Authorization' => 'Bearer ' . $accessToken,
                    'Content-Type' => 'application/json',
                ])->post($url, [
                    'messaging_product' => 'whatsapp',
                    'to' => $message->contact->phone, // Add recipient information
                    'type' => 'template',
                    'template' => [
                        "name" => $message->campaign->template->name,
                        "language" => [
                            "code" => $message->campaign->template->language
                        ],
                        "components" => json_decode($message->components)
                    ]
                ]);


                $statusCode = $response->status();
                $content = json_decode($response->body(), true);
                //dd($content);
                $message->created_at = now();
                if (isset($content['messages'])) {
                    $message->fb_message_id = $content['messages'][0]['id'];
                } else {
                    $message->error = isset($content['error']) ? $content['error']['message'] : "Unknown error";
                    //dd($content);
                }
                $message->status = 1;
                $message->update();
                // Handle the response as needed based on $statusCode and $content
            } catch (\Exception $e) {
                //dd($e);
                // Handle the exception
            }
        }
    }

    public function getContact($phone, $name, $company_id)
    {
        $onlyDigits = preg_replace('/[^0-9]/', '', $phone);
        $phonesToCheck = [];

        $phonesToCheck[] = $onlyDigits;
        $phonesToCheck[] = "+" . $onlyDigits;

        if (strlen($onlyDigits) === 10) {
            $withNine = substr($onlyDigits, 0, 2) . '9' . substr($onlyDigits, 2);
            $phonesToCheck[] = $withNine;
            $phonesToCheck[] = '+' . $withNine;
        }

        if (strlen($onlyDigits) === 11 && substr($onlyDigits, 0, 2) !== '55') {
            $noNine = substr($onlyDigits, 0, 2) . substr($onlyDigits, 3);
            $phonesToCheck[] = $noNine;
            $phonesToCheck[] = '+' . $noNine;
        }

        if (strlen($onlyDigits) === 11 && substr($onlyDigits, 0, 2) === '55') {
            $ddd  = substr($onlyDigits, 2, 2);
            $rest = substr($onlyDigits, 4);

            if (strlen($rest) === 8) {
                $withNine = '55' . $ddd . '9' . $rest;
                $phonesToCheck[] = $withNine;
                $phonesToCheck[] = '+' . $withNine;
            }
        }

        if (strlen($onlyDigits) === 12 && substr($onlyDigits, 0, 2) === '55') {
            $ddd  = substr($onlyDigits, 2, 2);
            $rest = substr($onlyDigits, 4); // 8 dígitos

            if (strlen($rest) === 8) {
                $withNine = "55{$ddd}9{$rest}";
                $phonesToCheck[] = $withNine;
                $phonesToCheck[] = "+{$withNine}";
            }

            if (strlen($rest) === 9 && $rest[0] === '9') {
                $noNine = "55{$ddd}" . substr($rest, 1);
                $phonesToCheck[] = $noNine;
                $phonesToCheck[] = "+{$noNine}";
            }
        }

        if (strlen($onlyDigits) === 13 && substr($onlyDigits, 0, 2) === '55') {
            $ddd  = substr($onlyDigits, 2, 2);
            $rest = substr($onlyDigits, 4); // 9 dígitos

            if ($rest[0] === '9') {
                $noNine = '55' . $ddd . substr($rest, 1);
                $phonesToCheck[] = $noNine;
                $phonesToCheck[] = '+' . $noNine;
            }
        }

        $phonesToCheck = array_unique(array_filter($phonesToCheck));

        $contact = Contact::where('company_id', $company_id)
            ->where(function($query) use ($phonesToCheck) {
                foreach ($phonesToCheck as $phoneVariation) {
                    $query->orWhere('phone', $phoneVariation);
                }
            })
            ->first();

        if ($contact) {
            if ($contact->phone !== $phone) {
                $contact->phone = $phone;
                $contact->save();
            }

            $contactPhone = ContactPhones::where('contact_id', $contact->id)
                ->where('type', ContactPhoneTypesEnum::WHATSAPP)
                ->first();

            if ($contactPhone) {
                if ($contactPhone->phone !== $phone) {
                    $contactPhone->phone = $phone;
                    $contactPhone->save();
                }
            } else {
                ContactPhones::create([
                    'contact_id' => $contact->id,
                    'phone' => edittelefone($phone),
                    'type' => ContactPhoneTypesEnum::WHATSAPP
                ]);
            }
        } else {
            $contact = Contact::create([
                'name' => $name,
                'phone' => $phone,
                'avatar' => '',
                'company_id' => $company_id,
                'has_chat' => true,
                'created_at' => now(),
                'updated_at' => now(),
                'last_support_reply_at' => null,
                'last_reply_at' => now(),
                "last_message" => "",
                "is_last_message_by_contact" => true,
                "is_oficial" => true,
            ]);

            ContactPhones::create([
                'contact_id' => $contact->id,
                'phone' => edittelefone($phone),
                'type' => ContactPhoneTypesEnum::WHATSAPP
            ]);
        }

        return $contact;
    }

    public function saveMessage(SaveMessageRequest $request)
    {
        try {
            if (Auth::guard('sanctum')->check()) {
                $client = Auth::guard('sanctum')->user();
                $companyId = $client->company_id;

                $result = (new MessageService)->saveMessages($companyId, $client->id, $request);

                if ($result['status'] === 'erro') {
                    return response()->json(
                        ['error' => $result['message'], 'code' => $result['code'] ?? null],
                        $result['code'] ?? 500
                    );
                }

                return response()->json([
                    'status' => 'sucesso',
                    'message' => 'Dados salvos com sucesso',
                ], 201);

            } else {
                return response()->json([
                    'status' => 'erro',
                    'message' => 'Acesso negado. Token inválido ou ausente.',
                ], 401);
            }
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'erro',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function saveContact(SaveContactRequest $request)
    {
        try {
            if (Auth::guard('sanctum')->check()) {
                $client = Auth::guard('sanctum')->user();
                $companyId = $client->company_id;

                $result = (new ContactService)->saveContact($companyId, $request, $client->id);

                if ($result['status'] === 'erro') {
                    return response()->json(
                        ['error' => $result['message'], 'code' => $result['code'] ?? null],
                        $result['code'] ?? 500
                    );
                }

                return response()->json([
                    'status' => 'sucesso',
                    'message' => 'Dados salvos com sucesso',
                ], 201);
            } else {
                return response()->json([
                    'status' => 'erro',
                    'message' => 'Acesso negado. Token inválido ou ausente.',
                ], 401);
            }
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'erro',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function getContato($contactId)
    {
        try {
            if (Auth::guard('sanctum')->check()) {
                $contact = Contact::find($contactId);

                if (!$contact) {
                    return [
                        'status' => 'erro',
                        'message' => 'Contato nao encontrado',
                        'code' => 404
                    ];
                }

                $client = Auth::guard('sanctum')->user();
                $companyId = $client->company_id;

                if ($contact->company_id !== $companyId) {
                    return [
                        'status' => 'erro',
                        'message' => 'Acesso negado. Token inválido ou ausente.',
                        'code' => 401
                    ];
                }

                $customFields = ContactCustomFieldValue::where('contact_id', $contactId)->get();
                return [
                    'status' => 'sucesso',
                    'data' => [
                        'contact' => $contact,
                        'customFields' => $customFields
                    ]
                ];
            } else {
                return [
                    'status' => 'erro',
                    'message' => 'Acesso negado. Token inválido ou ausente.',
                    'code' => 401
                ];
            }
        } catch (\Exception $e) {
            return [
                'status' => 'erro',
                'error' => 'Ocorreu um erro ao buscar o contato',
                'code' => 500
            ];
        }
    }

    public function getContatos(Request $request)
    {
        try {
            if (Auth::guard('sanctum')->check()) {
                $client = Auth::guard('sanctum')->user();
                $companyId = $client->company_id;

                $query = Contact::where('company_id', $companyId);

                if ($request->filled('data_inicio')) {
                    $query->whereDate('created_at', '>=', $request->data_inicio);
                }

                if ($request->filled('data_fim')) {
                    $query->whereDate('created_at', '<=', $request->data_fim);
                }

                if ($request->filled('tag')) {
                    $query->whereHas('contactTags', function ($q) use ($request) {
                        $q->where('tag_id', (int) $request->tag);
                    });
                }

                $contacts = $query->get();
                if ($contacts->isEmpty()) {
                    return [
                        'status' => 'sucesso',
                        'message' => 'Nenhum contato encontrado'
                    ];
                }

                $contacts = $query->paginate(10);

                return [
                    'status' => 'sucesso',
                    'data' => [
                        'contacts' => $contacts
                    ]
                ];
            } else {
                return [
                    'status' => 'erro',
                    'message' => 'Acesso negado. Token inválido ou ausente.',
                    'code' => 401
                ];
            }
        } catch (\Exception $e) {
            return [
                'status' => 'erro',
                'error' => 'Ocorreu um erro ao buscar o contato',
                'code' => 500
            ];
        }
    }

    public function getTags(Request $request)
    {
        try {
            if (Auth::guard('sanctum')->check()) {
                $client = Auth::guard('sanctum')->user();
                $companyId = $client->company_id;

                $tags = Tag::where('company_id', $companyId)->get();


                return response()->json([
                    'status' => 'sucesso',
                    'tags' => $tags,
                ]);
            } else {
                return response()->json([
                    'status' => 'erro',
                    'message' => 'Acesso negado. Token inválido ou ausente.',
                ], 401);
            }
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'erro',
                'message' => $e->getMessage(),
            ]);
        }
    }

    public function getKanban()
    {
        try {
            if (Auth::guard('sanctum')->check()) {
                $client = Auth::guard('sanctum')->user();
                $companyId = $client->company_id;

                $kanbans = KanbanBoard::where('company_id', $companyId)->with('columns')->get();

                return response()->json([
                    'status' => 'sucesso',
                    'kanbans' => $kanbans,
                ]);
            } else {
                return response()->json([
                    'status' => 'erro',
                    'message' => 'Acesso negado. Token inválido ou ausente.',
                ], 401);
            }
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'erro',
                'message' => $e->getMessage(),
            ]);
        }
    }

    public function receiveSentMessage(ReceiveSentMessageRequest $request)
    {
        try {
            if (Auth::guard('sanctum')->check()) {
                $client = Auth::guard('sanctum')->user();
                $companyId = $client->company_id;

                $tag = null;
                $contact = $this->getContact($request->phone, $request->name, $companyId);

                if(!is_null($request->tagId)){
                    $tag = Tag::where('company_id', $companyId)->where('id', $request->tagId)->first();

                    if(is_null($tag))
                    {
                        return response()->json([
                            'status' => 'erro',
                            'message' => 'Tag não encontrada.',
                        ], 404);
                    }
                }

                $message = Message::create([
                    "contact_id" => $contact->id,
                    "company_id" => $companyId,
                    "value" => $request->text,
                    "header_image" => "",
                    "header_document" => "",
                    "header_video" => "",
                    "header_location" => "",
                    "message_type" => 2,
                    "is_message_by_contact" => 0,
                    "is_campign_messages" => false,
                    "status" => 1,
                    "user_id" => $client->id,
                    "buttons" => "[]",
                    "components" => "",
                    "fb_message_id" => "",
                    'step' => 5
                ]);

                (new OpenAiHelper)->addThreadMessage($request->text, $contact, 'assistant');
                event(new Chatlistchange($contact->id, $companyId));

                $contact->update(['last_message' => $request->text, 'last_reply_at' => now()]);

                if(!is_null($tag))
                {
                    $existingTag = ContactsTags::where('contact_id', $contact->id)
                    ->where('tag_id', $tag->id)
                    ->first();

                    if ($existingTag) {
                        return response()->json([
                            'status' => 'sucesso',
                            'message' => 'Mensagem integrada com sucesso, a tag já estava atribuída ao usuário.',
                            'message_id' => $message->id
                        ]);
                    }

                    ContactsTags::create([
                        "contact_id" => $contact->id,
                        "tag_id" => $tag->id
                    ]);

                    return response()->json([
                        'status' => 'sucesso',
                        'message' => 'Mensagem integrada com sucesso. Tag Atribuída com sucesso!',
                        'message_id' => $message->id
                    ]);

                }

                return response()->json([
                    'status' => 'sucesso',
                    'message' => 'Mensagem integrada com sucesso',
                    'message_id' => $message->id
                ]);
            } else {
                return response()->json([
                    'status' => 'erro',
                    'message' => 'Acesso negado. Token inválido ou ausente.',
                ], 401);
            }
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'erro',
                'message' => 'Houve um erro ao processar o seu endpoint',
            ], 500);
        }

    }

    public function receiveMessage(Request $request, $token)
    {
        $webhook = WebhooksMeta::create([
            'body' => $request->all(),
            'headers' => $request->headers->all()
        ]);

        try {
            $value = $request->entry[0]['changes'][0]['value'];
            if (isset($value['statuses'])) {
                return response()->json(['send' => true]);
            }
        } catch (\Throwable $th) {
            //throw $th;
        }


        $token = PersonalAccessToken::findToken($token);
        if ($token) {

            try {
                $result = (new TemplateStatusService)->receiveWebhook($request);

                if($result['status']){
                    Log::channel('meta-status-webhook')->info('Status do template '.$result['template_id'].' atualizado com sucesso no webhook -> '. $webhook->id);
                }
            } catch (\Throwable $th) {
                Log::channel('meta-status-webhook')->warning('Houve um erro ao receber o status do webhook -> '. $webhook->id);
            }

            try {
                $result = (new TemplateCategoryService)->receiveWebhook($request);

                if($result['status']){
                    Log::channel('meta-category-webhook')->info('Categoria do template '.$result['template_id'].' atualizada com sucesso no webhook -> '. $webhook->id);
                }
            } catch (\Throwable $th) {
                Log::channel('meta-category-webhook')->warning('Houve um erro ao receber a categoria do webhook -> '. $webhook->id);
            }

            // Token is valid
            // Proceed with the request handling

            //Find company based on the WABAID
            $wabaid = $request->entry[0]['id'];
            try {
                $phoneId = $request->entry[0]['changes'][0]->value->metadata->phone_number_id;
                $company_id = Config::where('value', $phoneId)->first()->model_id;
            } catch (\Throwable $th) {
                $company_id = Config::where('value', $wabaid)->first()->model_id;
            }

            if ($company_id) {
                $company = Company::find($company_id);
                if (!$company) {
                    return response()->json(['send' => false, 'error' => "Company not found"]);
                }
            } else {
                return response()->json(['send' => false, 'error' => "Company not found"]);
            }

            //Resend the Request to webhook
            try {
                $whatsapp_data_send_webhook = $company->getConfig('whatsapp_data_send_webhook', "");
                if (strlen($whatsapp_data_send_webhook) > 5) {
                    //Send the data to a webhook
                    Http::post($whatsapp_data_send_webhook, $request->all());
                }
            } catch (\Throwable $th) {
                //throw $th;
            }

            //Get the message object
            try {
                $value = $request->entry[0]['changes'][0]['value'];
                if (!isset($value['statuses'])) {
                    //Message receive
                    $phone = $value['messages'][0]['from'];

                    //Check if this phone is in the blacklist
                    $blacklist = $company->getConfig('black_listed_phone_numbers', "");
                    if (strlen($blacklist) > 5) {
                        $blacklist = explode(",", $blacklist);

                        if (in_array($phone, $blacklist)) {
                            return response()->json(['send' => false, 'error' => "Blacklisted"]);
                        }
                    }

                    $type = $value['messages'][0]['type'];
                    $name = $value['contacts'][0]['profile']['name'];
                    $messageID = $value['messages'][0]['id'];

                    $onlyDigits = preg_replace('/[^0-9]/', '', $phone);
                    $phonesToCheck = [];

                    $phonesToCheck[] = $onlyDigits;
                    $phonesToCheck[] = "+" . $onlyDigits;

                    if (strlen($onlyDigits) === 10) {
                        $withNine = substr($onlyDigits, 0, 2) . '9' . substr($onlyDigits, 2);
                        $phonesToCheck[] = $withNine;
                        $phonesToCheck[] = '+' . $withNine;
                    }

                    if (strlen($onlyDigits) === 11 && substr($onlyDigits, 0, 2) !== '55') {
                        $noNine = substr($onlyDigits, 0, 2) . substr($onlyDigits, 3);
                        $phonesToCheck[] = $noNine;
                        $phonesToCheck[] = '+' . $noNine;
                    }

                    if (strlen($onlyDigits) === 11 && substr($onlyDigits, 0, 2) === '55') {
                        $ddd  = substr($onlyDigits, 2, 2);
                        $rest = substr($onlyDigits, 4);

                        if (strlen($rest) === 8) {
                            $withNine = '55' . $ddd . '9' . $rest;
                            $phonesToCheck[] = $withNine;
                            $phonesToCheck[] = '+' . $withNine;
                        }
                    }

                    if (strlen($onlyDigits) === 12 && substr($onlyDigits, 0, 2) === '55') {
                        $ddd  = substr($onlyDigits, 2, 2);
                        $rest = substr($onlyDigits, 4); // 8 dígitos

                        if (strlen($rest) === 8) {
                            $withNine = "55{$ddd}9{$rest}";
                            $phonesToCheck[] = $withNine;
                            $phonesToCheck[] = "+{$withNine}";
                        }

                        if (strlen($rest) === 9 && $rest[0] === '9') {
                            $noNine = "55{$ddd}" . substr($rest, 1);
                            $phonesToCheck[] = $noNine;
                            $phonesToCheck[] = "+{$noNine}";
                        }
                    }

                    if (strlen($onlyDigits) === 13 && substr($onlyDigits, 0, 2) === '55') {
                        $ddd  = substr($onlyDigits, 2, 2);
                        $rest = substr($onlyDigits, 4); // 9 dígitos

                        if ($rest[0] === '9') {
                            $noNine = '55' . $ddd . substr($rest, 1);
                            $phonesToCheck[] = $noNine;
                            $phonesToCheck[] = '+' . $noNine;
                        }
                    }

                    $phonesToCheck = array_unique(array_filter($phonesToCheck));

                    $contact = Contact::where('company_id', $company_id)
                        ->where(function($query) use ($phonesToCheck) {
                            foreach ($phonesToCheck as $phoneVariation) {
                                $query->orWhere('phone', $phoneVariation);
                            }
                        })
                        ->first();

                    if ($contact) {
                        if ($contact->phone !== $phone) {
                            $contact->phone = $phone;
                            $contact->save();
                        }

                        $contactPhone = ContactPhones::where('contact_id', $contact->id)
                            ->where('type', ContactPhoneTypesEnum::WHATSAPP)
                            ->first();

                        if ($contactPhone) {
                            if ($contactPhone->phone !== $phone) {
                                $contactPhone->phone = $phone;
                                $contactPhone->save();
                            }
                        } else {
                            ContactPhones::create([
                                'contact_id' => $contact->id,
                                'phone' => edittelefone($phone),
                                'type' => ContactPhoneTypesEnum::WHATSAPP
                            ]);
                        }
                    } else {
                        $contact = Contact::create([
                            'name' => $name,
                            'phone' => $phone,
                            'avatar' => '',
                            'company_id' => $company->id,
                            'has_chat' => true,
                            'created_at' => now(),
                            'updated_at' => now(),
                            'last_support_reply_at' => null,
                            'last_reply_at' => now(),
                            "last_message" => "",
                            "is_last_message_by_contact" => true,
                            "is_oficial" => true,
                        ]);

                        ContactPhones::create([
                            'contact_id' => $contact->id,
                            'phone' => edittelefone($phone),
                            'type' => ContactPhoneTypesEnum::WHATSAPP
                        ]);
                    }

                    try {
                        // Cria o card no kanban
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
                        Log::channel('kanban-task')->warning('Houve um erro ao criar um kanban task para o contato ' . $contact->id . ' mensagem ->' . $msg->id . ' - ' . $th->getMessage());
                    }

                    if ($type == "image") {
                        //We need to download and store the image
                        $urlLink = $this->downloadAndStoreMedia($value['messages'][0]['image']['id'], ".jpg", $company);
                        $message = $contact->sendMessage($urlLink, true, false, "IMAGE", $messageID);
                    } else if ($type == "audio") {
                        // We need to download and store the audio
                        $urlLink = $this->downloadAndStoreMedia($value['messages'][0]['audio']['id'], '.mp3', $company);
                        $contents = file_get_contents($urlLink);
                        $message = (new AudioService)->createTranscription($company, $contents, "audio.mp3");
                        if(isset($message['text']) && !is_null($message['text'])){
                            $message = $contact->sendMessage($message['text'], true, false, "TEXT", $messageID);
                            (new ReceiveMessageService)->createTag($message);
                        }
                    } else if ($type == "video") {
                        //We need to download and store the video
                        $urlLink = $this->downloadAndStoreMedia($value['messages'][0]['video']['id'], '.mp4', $company);
                        $message = $contact->sendMessage($urlLink, true, false, "VIDEO", $messageID);
                    } else if ($type == "document") {
                        //We need to download and store the video
                        $urlLink = $this->downloadAndStoreMedia($value['messages'][0]['document']['id'], '.pdf', $company);
                        $message = $contact->sendMessage($urlLink, true, false, "DOCUMENT", $messageID);
                    } else if ($type == "text") {

                        $message = $value['messages'][0]['text']['body'];
                        //Store the message
                        $message = $contact->sendMessage($message, true, false, "TEXT", $messageID);
                        (new ReceiveMessageService)->createTag($message);
                    } else if ($type == "interactive") {
                        if ($value['messages'][0]['interactive']['type'] == "button_reply") {
                            $messageContent = $value['messages'][0]['interactive']['button_reply']['title'];
                            //Store the message
                            $message = $contact->sendMessage($messageContent, true, false, "TEXT", $messageID);

                            try {
                                //Send the button reply ID to the bot
                                $messageButtonID = $value['messages'][0]['interactive']['button_reply']['id'];
                                $contact->botReply($messageButtonID, $message);
                            } catch (\Throwable $th) {
                                //throw $th;
                            }
                        }
                    } else if ($type == "contacts" || $type == "contact") {
                        $message = $contact->sendMessage(__("Contact message is sent. But the message format is unsupported"), true, false, "TEXT", $messageID);
                    } else if ($type == "location") {

                        //return response()->json(['send' => "Location"]);
                        $message = "https://www.google.com/maps?q=" . $value['messages'][0]['location']['latitude'] . ',' . $value['messages'][0]['location']['longitude'];
                        //Store the message
                        $message = $contact->sendMessage($message, true, false, "LOCATION", $messageID);
                    } else if ($type == "button") {
                        $message = $value['messages'][0]['button']['text'];
                        //Store the message
                        $message = $contact->sendMessage($message, true, false, "TEXT", $messageID);
                    }
                }

                return response()->json(['send' => true]);
            } catch (\Throwable $th) {
                dd($th);
                return response()->json(['send' => false, 'error' => $th, 'data' => $request]);
            }
        } else {
            return response()->json(['send' => false]);
        }
    }

    public function downloadAndStoreMedia($mediaID, $ext = ".jpg", Company $company)
    {
        $url =  self::$facebookAPI . $mediaID;
        $accessToken = $this->getToken($company);

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $accessToken,
                'Content-Type' => 'application/json',
            ])->get($url);

            $content = json_decode($response->body(), true);

            $responseImage = $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $accessToken,
            ])->get($content['url']);

            $fileContents = $responseImage->getBody()->getContents();

            // Define the local path where you want to save the downloaded file
            if (config('settings.use_s3_as_storage', false)) {

                if($ext == '.mp3'){
                    $fileName = 'uploads/media/received/' . $company->id . "/" . $content['id'] .'.ogg';
                    Storage::disk('s3')->put($fileName, $fileContents);
                    $url = Storage::disk('s3')->url($fileName);
                    $ffmpeg = FFMpeg::create();
                    $audioFile = $ffmpeg->open($url);
                    $formatmp3 = new Mp3();
                    $storagePath = $company->id . $content['id'] .'.mp3';
                    $fullPath = Storage::disk('temp_audios')->path($storagePath);
                    $audioFile->save($formatmp3, $fullPath);
                    $fileName = 'uploads/media/received/' . $company->id . "/" . $content['id'] .'.mp3';
                    Storage::disk('s3')->put($fileName, file_get_contents($fullPath));
                    $fullPath = Storage::disk('temp_audios')->delete($storagePath);
                    return Storage::disk('s3')->url($fileName);
                }else {
                    $fileName = 'uploads/media/received/' . $company->id . "/" . $content['id'] . $ext;
                    $path = Storage::disk('s3')->put($fileName, $fileContents);
                    return Storage::disk('s3')->url($fileName);
                }
            } else {
                //Regular
                $localPath = public_path('uploads/media/' . $content['id'] . $ext);
                file_put_contents($localPath, $fileContents);
                $url = config('app.url') . "/uploads/media/" . $content['id'] . $ext;
                return preg_replace('#(https?:\/\/[^\/]+)\/\/#', '$1/', $url);
            }
        } catch (\Throwable $e) {
            dd($e);
        }
    }

    public function verifyWebhook(Request $request, $tokenViaURL)
    {
        $mode = $request->query('hub_mode');
        $token = $request->query('hub_verify_token');
        $challenge = $request->query('hub_challenge');
        $token = PersonalAccessToken::findToken($token);
        if ($token) {
            // Token is valid
            // Proceed with the request handling
            // Check if a token and mode were sent
            if ($mode && $token) {
                // Check the mode and token sent are correct
                if ($mode === 'subscribe') {
                    $user = User::findOrFail($token->tokenable_id);
                    Auth::login($user);

                    //Company
                    $company = $this->getCompany();
                    //$company = Company::find(1);

                    $company->setConfig('whatsapp_webhook_verified', "yes");
                    // Respond with 200 OK and challenge token from the request
                    return response($challenge, 200);
                } else {
                    // Respond with '403 Forbidden' if verify tokens do not match
                    return response()->json([], 403);
                }
            }
        } else {
            return response()->json([], 403);
        }
    }



    public function loadTemplatesFromWhatsApp($after = "")
    {
        $url =  self::$facebookAPI . $this->getAccountID() . '/message_templates';
        $queryParams = [
            'fields' => 'name,category,language,quality_score,components,status',
            'limit' => 100
        ];
        if ($after != "") {
            $queryParams['after'] = $after;
        }
        $headers = [
            'Authorization' => 'Bearer ' . $this->getToken()
        ];

        $response = Http::withHeaders($headers)->get($url, $queryParams);




        // Handle the response here
        if ($response->successful()) {
            $responseData = $response->json();


            //On success - remove all previous templates, if on initial call
            if ($after == "") {
                Template::query()->each(function ($model) {
                    try {
                        $model->delete();
                    } catch (\Throwable $th) {
                    }
                });
            }



            $companyID = $this->getCompany()->id;
            foreach ($responseData['data'] as $key => $template) {
                //Insert new messages
                try {
                    $data = [
                        'name' => $template['name'],
                        'category' => $template['category'],
                        'language' => $template['language'],
                        'status' => $template['status'],
                        'id' => $template['id'],
                        'company_id' => $companyID,
                        'components' => json_encode($template['components']),
                    ];
                    $template = Template::upsert($data, 'id', ['components', 'status']);
                } catch (\Throwable $th) {
                    //throw $th;
                    //dd($th);
                }
            }

            //Check if we have more templates
            if ($responseData['paging'] && isset($responseData['paging']['next']) && isset($responseData['paging']['cursors']['after'])) {
                return $this->loadTemplatesFromWhatsApp($responseData['paging']['cursors']['after']);
            } else {
                return true;
            }

            // Process $responseData as needed
        } else {
            // Handle error response
            return false;
        }
    }

    public function addNineToPhone($phone)
    {
        $number = trim($phone);

        if (str_starts_with($number, "55") && strlen($number) == 12) {
            $ddd = substr($number, 0, 4);
            $parteNumero = substr($number, 4);
            $number = $ddd . "9" . $parteNumero;
        }

        return $number;
    }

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

    public function uploadAudioMeta(Company $company, $url)
    {
        try {
            $endpoint = '/'.$company->getConfig('whatsapp_phone_number_id').'/media';
            $token = $company->getConfig('meta_access_token');

            $headers = [];
            $fullName = basename($url);
            $binary = file_get_contents($url);

            $response = (new TemplateService)->makeRequestToMetaWithFilesProduct($token, $endpoint, $headers, $binary, $fullName);

            if($response->successful()){
                return $response->json();
            }

            throw new \Exception(json_encode($response->json()));
        } catch (\Throwable $th) {
            Log::channel('meta-template')->warning('Houve um erro ao enviar um arquivo em uma sessão de upload da companhia ' . $company->id . ' na Meta ' . $th->getMessage(). " ". $th->getTraceAsString());
            throw new \Exception('Houve um erro ao enviar um arquivo em uma sessão de upload da companhia na Meta');
        }
    }

    public function sendMessageToWhatsApp(Message $message, $contact)
    {
        $company = $contact->company;
        $url =  self::$facebookAPI . $this->getPhoneID($company) . '/messages';
        $accessToken = $this->getToken($company);
        if (strlen($accessToken > 5)) {
            try {

                $dataToSend = [
                    'messaging_product' => 'whatsapp',
                    'to' => $this->addNineToPhone($contact->phone), // Add recipient information
                ];

                if (strlen($message->buttons) > 5) {
                    //Interactive message
                    $dataToSend['type'] = 'interactive';


                    $dataToSend['interactive']['body'] = [
                        'text' => $message->value,
                    ];

                    //Header if available
                    if (strlen($message->header_text) > 0) {
                        $dataToSend['interactive']['header'] = [
                            'type' => 'text',
                            'text' => $message->header_text,
                        ];
                    }

                    //Footer if available
                    if (strlen($message->footer_text) > 0) {
                        $dataToSend['interactive']['footer'] = [
                            'text' => $message->footer_text,
                        ];
                    }

                    //->is_cta is runtime property
                    if ($message->is_cta) {
                        unset($message->is_cta); //We don't need this, since will cause error
                        $dataToSend['interactive']['type'] = "cta_url";
                        $dataToSend['interactive']['action'] = array_values(json_decode($message->buttons, true))[0];
                    } else {
                        //Reply buttons
                        $dataToSend['interactive']['type'] = "button";
                        $dataToSend['interactive']['action']['buttons'] = array_values(json_decode($message->buttons, true));
                    }
                } else if (strlen($message->value) > 0) {
                    //Text message
                    $dataToSend['type'] = 'text';

                    if (config('settings.is_demo', false)) {
                        //Demo
                        $dataToSend['text'] = [
                            'body' => "[THIS IS DEMO] " . $message->value,
                            'preview_url' => true,
                        ];
                    } else {
                        //Production
                        $dataToSend['text'] = [
                            'body' => $message->value,
                            'preview_url' => true,
                        ];
                    }
                } else if (strlen($message->header_image) > 0) {
                    $dataToSend['type'] = 'image';
                    $dataToSend['image'] = [
                        'link' => $message->header_image
                    ];
                } else if (strlen($message->header_video) > 0) {
                    if (substr($message->header_video, -4) === ".mp3") {
                        $dataToSend['type'] = 'audio';
                        $dataToSend['audio'] = [
                            'link' => $message->header_video
                        ];
                    } else {
                        $dataToSend['type'] = 'video';
                        $dataToSend['video'] = [
                            'link' => $message->header_video
                        ];
                    }
                } else if (strlen($message->header_audio) > 0) {
                    $dataToSend['type'] = 'audio';
                    try {
                        $id = $this->uploadAudioMeta($contact->company, $message->header_audio)['id'];
                        $dataToSend['audio'] = [
                            'id' => $id,
                            'voice' => true
                        ];
                    } catch (\Throwable $th) {
                        $dataToSend['audio'] = [
                            'link' => $message->header_audio,
                            'voice' => true
                        ];
                    }
                } else if (strlen($message->header_document) > 0) {
                    $path = parse_url($message->header_document, PHP_URL_PATH);
                    $filename = pathinfo($path, PATHINFO_FILENAME);
                    $dataToSend['type'] = 'document';
                    $dataToSend['document'] = [
                        'link' => $message->header_document,
                        "filename" => $filename,
                    ];
                }
                $response = Http::withHeaders([
                    'Authorization' => 'Bearer ' . $accessToken,
                    'Content-Type' => 'application/json',
                ])->post($url, $dataToSend);
                
                $statusCode = $response->status();
                $content = json_decode($response->body(), true);

                $message->update(['step' => MessageStatus::SENT, 'fb_message_id' => $content['messages'][0]['id'], 'status' => 1]);
                $contact->has_chat = true;
                $contact->last_reply_at = now();
                $contact->last_client_reply_at = now();
                $contact->is_last_message_by_contact = true;
                $contact->last_message = $this->trimString($message->value, 40);
                $contact->update();
                if (!is_null($message->aggregated_message_user_id)) {
                    Message::where('aggregated_message_user_id', $message->aggregated_message_user_id)->update(['step' => MessageStatus::SENT]);
                    AggregatedMessageUser::find($message->aggregated_message_user_id)->update(['step' => MessageStatus::SENT]);
                }
                event(new Chatlistchange($contact->id, $contact->company_id));

                if (isset($content['error'])) {
                    $message->error = $content['error']['message'];
                    $message->update();
                }

                // Handle the response as needed based on $statusCode and $content
            } catch (\Exception $e) {
                //if debug mode is on
                if (config('app.debug', false)) {
                    dd($e);
                }
            }
        }
    }

    public function createTemplate($request)
    {
        $url =  self::$facebookAPI . $this->getAccountID() . '/message_templates';

        $headers = [
            'Authorization' => 'Bearer ' . $this->getToken()
        ];

        $response = Http::withHeaders($headers)->post($url, [
            'name' => Str::lower(str_replace(' ', '_', $request->name)),
            'category' => $request->category,
            'language' => $request->language,
            'allow_category_change' => true,
            'components' => [
                [
                    "type" => "BODY",
                    "text" => $request->input('body'),
                ]
            ],
        ])->json();
    }
}
