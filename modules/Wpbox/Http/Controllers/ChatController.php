<?php

namespace Modules\Wpbox\Http\Controllers;

use App\Enums\ContactPhoneTypesEnum;
use App\Helpers\OpenAiHelper;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Http\Controllers\Controller;
use App\Jobs\SendEvolutionMessage;
use App\Models\Company;
use App\Models\ContactsTags;
use App\Models\Tag;
use Modules\Contacts\Models\Contact;
use Modules\Wpbox\Models\Message;
use Illuminate\Support\Facades\Storage;
use Modules\Wpbox\Models\Reply;
use Modules\Wpbox\Models\Template;
use Modules\Wpbox\Traits\Whatsapp;
use Illuminate\Support\Facades\Validator;
use Modules\Wpbox\Events\Chatlistchange;
use Modules\Wpbox\Events\ContactReplies;
use App\Services\Evolution\SendMessageService;
use App\Services\Evolution\SendMessageServiceMeta;
use App\Services\OpenAI\ThreadService;
use Illuminate\Support\Facades\DB;
use App\Services\Integration\JwtIntegrationService;
use App\Enums\IntegrationClinicaRyka;
use App\Enums\KanbanListStatus;
use App\Enums\TemplateChannelsEnum;
use App\Enums\TemplateTypesEnum;
use App\Formats\OpusFormat;
use App\Jobs\FollowJourney\SendTemplateMessage;
use App\Models\ContactPhones;
use App\Models\Kanban;
use App\Models\KanbanBoard;
use App\Models\KanbanColumnContacts;
use App\Models\KanbanList;
use App\Models\KanbanTask;
use App\Models\TemplatesEvo;
use App\Models\TemplatesMeta;
use App\Models\User;
use App\Scopes\CompanyScope;
use App\Services\Integration\ActionIntegrationService;
use App\Services\Integration\ContactIntegrationService;
use App\Services\Integration\TagIntegrationService;
use App\Services\KanbanHistory\KanbanHistoryService;
use App\Services\Meta\TemplateService;
use FFMpeg\Coordinate\TimeCode;
use Illuminate\Support\Facades\Log;
use Modules\Contacts\Models\Country;
use FFMpeg\FFMpeg;
use FFMpeg\Filters\Audio\SimpleFilter;
use FFMpeg\Format\Audio\Aac;
use FFMpeg\Format\Audio\Mp3;
use FFMpeg\Format\Audio\Wav;

class ChatController extends Controller
{
    use Whatsapp;

    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        if (session('company_id') && ($this->getCompany()->getConfig('evolution_whatsapp_settings_done', 'no') != 'yes' && $this->getCompany()->getConfig('whatsapp_settings_done', 'no') != 'yes' )) {
            return redirect(route('whatsapp.setup'));
        }

        if (session('company_id') == config('meta.company') && ($this->getCompany()->getConfig('whatsapp_webhook_verified', 'no') != 'yes' || $this->getCompany()->getConfig('whatsapp_settings_done', 'no') != 'yes')) {
            return redirect(route('setup-api-oficial'));
        }

        $templates = Template::where('status', 'APPROVED')->select('name', 'id', 'language')->get();
        $replies = Reply::get();

        //Find the users of the company
        if (auth()->user()->hasRole('owner') || (auth()->user()->hasRole('staff') && auth()->user()->manager == 1)) {
            $users = $this->getCompany()
                ->users()
                ->pluck('name', 'id')
                ->put(0, 'Inteligência Artificial')
                ->sort();
        } else {
            $users = $this->getCompany()
                ->users()
                ->where('id', auth()->id())
                ->pluck('name', 'id')
                ->put(0, 'Inteligência Artificial')
                ->sort();
        }

        return view('wpbox::chat.master', [
            'templates' => $templates->toArray(),
            'replies' => $replies->toArray(),
            'users' => $users->toArray(),

        ]);
    }

    /**
     * API
     */
    public function chatlist(Request $request, Contact $contact)
    {
        $tab = $request->chats;

        if (auth()->user()->hasRole('owner') || (auth()->user()->hasRole('staff') && auth()->user()->manager == 1)) {
            $queryChat = Contact::withoutGlobalScopes([CompanyScope::class])->
            where('has_chat', 1)->where('contacts.company_id', session('company_id'))->with('country')->orderBy('last_reply_at', 'DESC')->orderBy('id', 'DESC');
        } else {
            $queryChat = Contact::withoutGlobalScopes([CompanyScope::class])->
            where('has_chat', 1)
            ->where('contacts.company_id', session('company_id'))
            ->where(function ($q) {
                $q->where('user_id', auth()->id())
                ->orWhere(function ($q2) {
                    $q2->whereNull('user_id')
                        ->where('transferred_to', auth()->id());
                });
            })
            ->with('country')
            ->orderBy('last_reply_at', 'DESC')
            ->orderBy('id', 'DESC');

        }

        switch ($tab) {
            case 'mine':
                $queryChat = $queryChat->where('user_id', auth()->user()->id);
                break;
            case 'ia':
                $queryChat = $queryChat->whereNull('user_id');
                break;
            case 'unread':
                $queryChat = $queryChat->where('read_message', 0);
                break;
            default:
                break;
        }

        if (!empty(trim($request->search))) {
            $search = strtolower(trim($request->search));

            $queryChat = $queryChat->where(function ($q) use ($search) {
                $q->whereRaw("LOWER(contacts.name) LIKE ?", ["{$search}%"])
                ->orWhereRaw("LOWER(contacts.name) LIKE ?", ["%{$search}%"])
                ->orWhereRaw("REGEXP_REPLACE(phone, '^55', '') LIKE ?", ["%{$search}%"]);
            });
        }


        if ($request->has('user_id') && $request->user_id != '') {
            $userId = $request->user_id;
            $queryChat = $queryChat->where('user_id', $userId);
        }

        if ($request->has('tag') && !empty($request->tag)) {
            $tags = is_array($request->tag) ? $request->tag : [$request->tag];
            $queryChat->whereIn('contacts_tags.tag_id', $tags);
        }
        if ($request->has('whatsapp') && $request->whatsapp != '') {
            $whatsapp = $request->whatsapp;
            $queryChat = $queryChat->where('is_oficial', $whatsapp);
        }

        $chatList = $queryChat
            ->leftJoin('contacts_tags', function ($join) {
                $join->on('contacts_tags.contact_id', '=', 'contacts.id')
                    ->whereNull('contacts_tags.deleted_at');
            })
            ->leftJoin('tags', 'tags.id', '=', 'contacts_tags.tag_id')
            ->select(
                'contacts.*',
                DB::raw('GROUP_CONCAT(CASE WHEN tags.type IN (0,5,3) THEN contacts_tags.tag_id END) as tags')
            )
            ->with('latestMessage')
            ->groupBy('contacts.id')
            ->paginate(10);

        foreach ($chatList as $chat) {
            $userlastMessage = null;

            if ($chat->by_contact == 0 && $chat->message_type == 1 && $chat->status == 1) {
                $userlastMessage = 'IA';
            }

            if ($chat->message_user_id != null) {
                $userlastMessage = User::find($chat->message_user_id)?->name;
            }

        }

        if (auth()->user()->hasRole('owner') || (auth()->user()->hasRole('staff') && auth()->user()->manager == 1)) {

            if ($request->has('user_id') && $request->user_id != '') {
                $userId = $request->user_id;
                $countChat = Contact::where('has_chat', 1)->where('contacts.company_id', session('company_id'))->where('user_id', $userId)->count();
                $countMine = 0;
                $countIA = 0;
                $countUnread = Contact::where('has_chat', 1)->where('contacts.company_id', session('company_id'))->where('user_id', $userId)->where('read_message', 0)->count();
            }
            else {
                $countChat = Contact::where('has_chat', 1)->where('contacts.company_id', session('company_id'))
                ->count();
                $countMine = Contact::where('has_chat', 1)->where('contacts.company_id', session('company_id'))->where('user_id', auth()->user()->id)->count();
                $countIA = Contact::where('has_chat', 1)->where('contacts.company_id', session('company_id'))->whereNull('user_id')->count();
                $countUnread = Contact::where('has_chat', 1)->where('contacts.company_id', session('company_id'))->where('read_message', 0)->count();
            }

        } else {
            $countChat = Contact::where('has_chat', 1)
            ->where('contacts.company_id', session('company_id'))
            ->where(function ($q) {
                $q->where('user_id', auth()->id())
                ->orWhere(function ($q2) {
                    $q2->whereNull('user_id')
                        ->where('transferred_to', auth()->id());
                });
            })
            ->count();

            $countMine = Contact::where('has_chat', 1)
            ->where('contacts.company_id', session('company_id'))
            ->where('user_id', auth()->id())
            ->count();

            $countIA = Contact::where('has_chat', 1)->where('contacts.company_id', session('company_id'))->whereNull('user_id')
            ->where('transferred_to', auth()->id())
            ->count();

            $countUnread = Contact::where('has_chat', 1)
            ->where('contacts.company_id', session('company_id'))
            ->where(function ($q) {
                $q->where('user_id', auth()->id())
                ->orWhere(function ($q2) {
                    $q2->whereNull('user_id')
                        ->where('transferred_to', auth()->id());
                });
            })
            ->where('read_message', 0)
            ->count();
        }

        return response()->json([
            'data' => $chatList,
            'status' => true,
            'errMsg' => '',
            'countAll' => $countChat,
            'countIA' => $countIA,
            'countMine' => $countMine,
            'userlastMessage' => $userlastMessage ?? null,
            'countUnread' => $countUnread
        ]);
    }

    public function assignContact(Request $request, Contact $contact)
    {
        // Validate the request...
        if ($request->user_id == 0) {
            $validatedData['user_id'] = null;
        } else {
            $validatedData = $request->validate([
                'user_id' => 'required|exists:users,id',
            ]);
        }

        // Assign the contact to the user
        if (auth()->user()->hasRole('owner') || (auth()->user()->hasRole('staff') && auth()->user()->manager == 1)) {
            $contact->transferred_to = $validatedData['user_id'];
        }
        $contact->user_id = $validatedData['user_id'];
        $contact->save();

        event(new Chatlistchange($contact->id, $contact->company_id));

        return response()->json([
            'status' => true,
            'message' => 'Contact assigned successfully',
        ]);
    }

    public function activeFollowUp(Request $request, Contact $contact)
    {
        $activeFollowUp = $request->input('activeFollowUp');
        $contact->active_followup = $activeFollowUp ? 0 : 1;
        $contact->save();

        return response()->json([
            'status' => true,
            'message' => 'Follow Up updated successfully',
            'activeFollowUpResponse' => $contact->active_followup
        ]);
    }

    public function getTag($contact)
    {

        $contact = Contact::find($contact);

        $tags = $contact->contactTags()->pluck('tag_id')->toArray();

        $tags = Tag::withTrashed()->whereIn('id', $tags)->get();

        return response()->json([
            'data'    =>  $tags,
            'status'  => true,
            'errMsg'  => '',
        ]);
    }

    public function deleteTagToCustomer(Tag $tag, Contact $customer, Company $company) {
        try {
            $customerIdClinicaRyka = $customer->clinica_ryka_id;
            $tagIdClinicaRyka = $tag->clinica_ryka_id;
            $clinicIdClinicaRyka = $company->clinic_id_clinica_ryka;
            $jwtToken = (new JwtIntegrationService)->generateJwtTokenIntegration($company);
            (new TagIntegrationService)->deleteTagToCustomerIntegration($customerIdClinicaRyka, $tagIdClinicaRyka, $clinicIdClinicaRyka, $jwtToken);
            Log::channel('integration-clinica-ryka')->warning("Tag deletada no contato con sucesso na integração");
        } catch(\Throwable $th) {
            Log::channel('integration-clinica-ryka')->warning("Erro ao deletar a tag no contato na integração: " . $th->getMessage());
        }

    }

    public function removeTag(Request $request)
    {
        $contact_id = $request->input('contact_id');
        $tag_id = $request->input('tag_id');

        ContactsTags::where('contact_id', $contact_id)->where('tag_id', $tag_id)->delete();

        $company = Company::find(session('company_id'));
        $tag = Tag::find($tag_id);
        $contact = Contact::find($contact_id);

        if(($company->integration_clinica_ryka == IntegrationClinicaRyka::INTEGRATED)
        &&
        $tag->clinica_ryka_id && $contact->clinica_ryka_id)
        {
            $this->deleteTagToCustomer($tag, $contact, $company);
        }

        return response()->json([
            'status' => true,
            'errMsg' => ''
        ]);
    }

    public function createTag(Request $request)
    {
        $contact_id = $request->input('contact_id');
        $tag_id = $request->input('tag_id');

        ContactsTags::create([
            'contact_id' => $contact_id,
            'tag_id' => $tag_id
        ]);

        $contact = Contact::find($contact_id);
        $tag = Tag::find($tag_id);
        $company = Company::find(session('company_id'));

        if($company->integration_clinica_ryka == IntegrationClinicaRyka::INTEGRATED && ($tag->clinica_ryka_id && $contact->clinica_ryka_id)) {
            (new TagIntegrationService)->integrationAssignTagToContact($tag, $contact, $company);
        }

        if($company->integration_clinica_ryka == IntegrationClinicaRyka::INTEGRATED && (is_null($tag->clinica_ryka_id) && $contact->clinica_ryka_id)) {
            (new TagIntegrationService)->CreateTagAndAssignTagToContact($tag, $contact, $company);
        }

        return response()->json([
            'status' => true,
            'errMsg' => ''
        ]);
    }

    public function getQuickMessages(Request $request)
    {
        $company_id = session('company_id');
        $contact_id = $request->get('contact_id');

        $contact = Contact::find($contact_id);

        if (!$contact) {
            return response()->json([
                'data' => [],
                'status' => false,
                'errMsg' => 'Contato não encontrado.',
            ]);
        }

        if ($contact->is_oficial == 0) {
            if (auth()->user()->hasRole('staff') && auth()->user()->manager == 0) {
                $quickMessages = TemplatesEvo::where('company_id', $company_id)
                    ->where('status', 1)
                    ->where('user_id', auth()->user()->id)
                    ->where('template_types_id', TemplateTypesEnum::QUICK_MESSAGES)
                    ->get();
            }

           if (auth()->user()->hasRole('owner') || (auth()->user()->hasRole('staff') && auth()->user()->manager == 1)) {
                $quickMessages = TemplatesEvo::where('company_id', $company_id)
                    ->where('status', 1)
                    ->where('user_id', auth()->user()->id)
                    ->where('template_types_id', TemplateTypesEnum::QUICK_MESSAGES)
                    ->get();
            }

        } else {
            if (auth()->user()->hasRole('staff') && auth()->user()->manager == 0) {
                $quickMessages = TemplatesMeta::where('company_id', $company_id)
                    ->where('status', 1)
                    ->where('user_id', auth()->user()->id)
                    ->where('template_types_id', TemplateTypesEnum::QUICK_MESSAGES)
                    ->get();
            }

            if (auth()->user()->hasRole('owner') || (auth()->user()->hasRole('staff') && auth()->user()->manager == 1)) {
                $quickMessages = TemplatesMeta::where('company_id', $company_id)
                ->where('status', 1)
                ->where('user_id', auth()->user()->id)
                ->where('template_types_id', TemplateTypesEnum::QUICK_MESSAGES)
                ->get();
            }

        }

        return response()->json([
            'data' => $quickMessages,
            'status' => true,
            'errMsg' => '',
        ]);
    }

    public function getAllTags()
    {
        $company_id = session('company_id');

        $tags = Tag::withTrashed()->where('company_id', $company_id)->get();

        return response()->json([
            'data'    =>  $tags,
            'status'  => true,
            'errMsg'  => '',
        ]);
    }

    public function getAllUsers()
    {
        $company_id = session('company_id');

        if (auth()->user()->hasRole('owner') || (auth()->user()->hasRole('staff') && auth()->user()->manager == 1)) {
           $users = User::where('company_id', $company_id)->get();
        } else {
            $users = User::where('company_id', $company_id)->where('id', auth()->user()->id)->get();
        }

        return response()->json([
            'data'    =>  $users,
            'status'  => true,
            'errMsg'  => '',
        ]);
    }

    public function getAllCountries()
    {
        $countries = Country::all();

        return response()->json([
            'data'    =>  $countries,
            'status'  => true,
            'errMsg'  => '',
        ]);
    }

    public function createContact(Request $request)
    {
        $this->validateRequest($request);

        $ddi = Country::findOrFail($request->country_id);

        $rawPhone = preg_replace('/\D/', '', $request->phone);

        if ($this->contactExists($ddi, $rawPhone, $request->is_oficial)) {
            $existingContact = Contact::where('phone', $ddi->phone_code . $rawPhone)->first();
            return response()->json([
                'error' => 'Já existe um contato com esse telefone.',
                'contact_id' => $existingContact ? $existingContact->id : null
            ], 409);
        }

        $phone = $this->formatPhoneByType($rawPhone, $request->is_oficial);

        $contact = Contact::create([
            'name'          => $request->name,
            'phone'         => $ddi->phone_code . $phone,
            'country_id'    => $request->country_id,
            'has_chat'      => true,
            'is_oficial'    => $request->is_oficial,
            'last_reply_at' => now(),
            'user_id'       => auth()->user()->id,
            'avatar'        => ''
        ]);

        ContactPhones::create([
            'contact_id' => $contact->id,
            'phone' => edittelefone($phone),
            'type' => ContactPhoneTypesEnum::WHATSAPP
        ]);

        $this->handleIntegrations($contact);

        return response()->json([
            'message' => 'Contato criado com sucesso!',
            'contact' => $contact
        ], 201);
    }

    private function validateRequest(Request $request): void
    {
        $request->validate([
            'name'       => 'required',
            'phone'      => 'required',
            'country_id' => 'required',
            'is_oficial' => 'required',
        ], [
            'name.required'       => 'O nome é obrigatório',
            'phone.required'      => 'O telefone é obrigatório',
            'country_id.required' => 'O país é obrigatório',
            'is_oficial.required' => 'O campo oficial é obrigatório',
        ]);
    }

    private function contactExists($ddi, string $phone, int $isOficial): bool
    {
        $with9  = $this->formatPhone($phone);
        $no9    = $this->unformatPhone($phone);

        $possiblePhones = [];

        if ($isOficial == 1) {
            $possiblePhones = [
                $ddi->phone_code . $with9,
                $ddi->phone_code . $no9,
            ];
        } else {
            $possiblePhones = [
                $ddi->phone_code . $no9 . '@s.whatsapp.net',
                $ddi->phone_code . $with9 . '@s.whatsapp.net',
            ];
        }

        return Contact::whereIn('phone', $possiblePhones)
            ->where('is_oficial', $isOficial)
            ->exists();
    }

    private function formatPhoneByType(string $phone, int $isOficial): string
    {
        if ($isOficial == 1) {
            return $this->unformatPhone($phone);
        }

        $phone = $this->formatPhone($phone);
        return $phone . '@s.whatsapp.net';
    }

    private function formatPhone(string $telefone): string
    {
        $telefone = preg_replace('/\D/', '', $telefone);

        // if (strlen($telefone) === 10) {
        //     $telefone = substr($telefone, 0, 2) . '9' . substr($telefone, 2);
        // }

        return $telefone;
    }

    private function unformatPhone(string $telefone): string
    {
        $telefone = preg_replace('/\D/', '', $telefone);

        if (strlen($telefone) === 11 && substr($telefone, 2, 1) === '9') {
            $telefone = substr($telefone, 0, 2) . substr($telefone, 3);
        }

        return $telefone;
    }

    private function handleIntegrations(Contact $contact): void
    {
        $companyId = session('company_id');
        $company = Company::find($companyId);

        if ($company && $company->integration_clinica_ryka == IntegrationClinicaRyka::INTEGRATED) {
            $this->createContactManualIntegration($contact, $company);
        }
    }
    public function createContactManualIntegration(Contact $contact, Company $company) {
        try {
            $contactPhone = $contact->phone;
            $contactName = $contact->name;
            $clinicIdClinicaRyka = $company->clinic_id_clinica_ryka;
            $userIdClinicaRyka = $company->user_id_clinica_ryka;
            $jwtToken = (new JwtIntegrationService)->generateJwtTokenIntegration($company);
            $contactClinicaRykaId = (new ContactIntegrationService)->createContactManualIntegration($contactPhone, $contactName, $clinicIdClinicaRyka, $userIdClinicaRyka, $jwtToken);
            $contact->clinica_ryka_id = $contactClinicaRykaId;
            $contact->save();
            Log::channel('integration-clinica-ryka')->info("Contato criado de forma manual na integração com sucesso!");
        } catch(\Throwable $th) {
            Log::channel('integration-clinica-ryka')->warning("Erro ao criar contato na integração: " . $th->getMessage());
        }
    }
    public function chatmessages($contact)
    {
        $messages = Message::with('user')
            ->where('contact_id', $contact)
            ->orderBy('id', 'desc')
            ->paginate(50);

        $messages->getCollection()->transform(function ($msg) {
            $msg->username = $msg->user ? $msg->user->name : null;
            $replyMsg = $msg->replyToMessage;
            $msg->reply_context = $replyMsg ? $replyMsg->value : null;
            $msg->reply_img = $replyMsg ? $replyMsg->header_image : null;

            $replyFbMsg = $msg->replyToFbMessage;
            $msg->reply_context_lead = $replyFbMsg ? $replyFbMsg->value : null;

            return $msg;
        });

        $authUser = auth()->user();

        $query = Contact::with(['country', 'latestMessage.user']);

        $isManager = $authUser->hasRole('owner') || ($authUser->hasRole('staff') && $authUser->manager == 1);

        if (!$isManager) {
            $query->where(function ($q) use ($authUser) {
                $q->where('user_id', $authUser->id)
                  ->orWhere(function ($q2) use ($authUser) {
                      $q2->whereNull('user_id')
                         ->where('transferred_to', $authUser->id);
                  });
            });
        }

        $contactObj = $query->where('contacts.id', $contact)->first();

        if (!$contactObj) {
            return response()->json([
                'data' => $messages,
                'contact' => null,
                'status' => false,
                'errMsg' => 'Chat não encontrado ou acesso negado.',
            ]);
        }

        $lastMsg = $contactObj->latestMessage;

        $contactObj->by_contact = $lastMsg ? $lastMsg->is_message_by_contact : null;
        $contactObj->status = $lastMsg ? $lastMsg->status : null;
        $contactObj->message_user_id = $lastMsg ? $lastMsg->user_id : null;
        $contactObj->message_type = $lastMsg ? $lastMsg->message_type : null;
        $contactObj->follow_up_messages_id = $lastMsg ? $lastMsg->follow_up_messages_id : null;

        $contactObj->message_user_name = null;
        if ($lastMsg && $lastMsg->user) {
            $nameParts = explode(' ', $lastMsg->user->name);
            $contactObj->message_user_name = $nameParts[0];
        }

        $notification = false;
        if ($contactObj->user_id || $contactObj->transferred_to == $authUser->id) {
            $notification = true;
        }

        return response()->json([
            'data'    => $messages,
            'contact' => $contactObj,
            'status'  => true,
            'errMsg'  => '',
            'notification' => $notification
        ]);
    }

    public function readMessage ($contact){
        $readMessage = Contact::find($contact);

        $readMessage->update([
            'read_message' => 1
        ]);
    }

    public function campaignActive(){
        $campaign = Company::where('id', session('company_id'))->first();
        return $campaign->campaign_module;
    }

    public function sendMessageToContact(Request $request, Contact $contact)
    {
        /**
         * Contact id
         * Message
         */
        // Create a validator instance
        $validator = Validator::make($request->all(), [
            'message' => 'required|string',
            'reply_to_message_id' => 'nullable|integer|exists:messages,id'
        ]);
        // Check if validation fails
        if ($validator->fails()) {
            $errorsText = $validator->errors()->all();
            // Convert the array of error messages to a single string
            $errorsString = implode("\n", $errorsText);
            return response()->json([
                'status' => false,
                'errMsg' => $errorsString,
            ]);
        } else if (strip_tags($request->message) != $request->message) {
            return response()->json([
                'status' => false,
                'errMsg' => __('Only text is allowed!'),
            ]);
        } else {
            // 1. Crie duas versões do texto
            $textForWhatsApp = strip_tags($request->message); // Texto puro com quebra de linha (\n)
            $replyToId = $request->input('reply_to_message_id', null);

            $message = Message::create([
                "contact_id" => $contact->id,
                "company_id" => $contact->company_id,
                "value" => $textForWhatsApp, // 2. Salva a versão com <br> no banco
                "header_text" => '',
                "footer_text" => '',
                "buttons" => "[]",
                "is_message_by_contact" => false,
                "is_campign_messages" => false,
                "status" => 0,
                "message_type" => 2,
                "user_id" => auth()->user()->id,
                "fb_message_id" => null,
                "reply_to_message_id" => $replyToId,
                "step" => 3,
            ]);

            // 3. Clone o objeto da mensagem para não alterar o que foi salvo
            $messageForSend = clone $message;
            $messageForSend->value = $textForWhatsApp; // Altere o valor do clone para o texto puro

            if ($contact->is_instagram == 1) {
                (new SendMessageServiceMeta)->sendMessageToOficialInstagram($messageForSend, $contact);
            }

            if ($contact->is_oficial == 1) {
                (new SendMessageServiceMeta)->sendMessageToOficialWPP($messageForSend, $contact);
            }
            // 4. Envie o clone com o texto puro para os serviços do WhatsApp
            if ($contact->is_oficial == 0) {
                (new SendMessageService)->sendMessageToWhatsApp($messageForSend, $contact);
            }


            // 5. Use o texto puro também para o OpenAiHelper
            (new OpenAiHelper)->addThreadMessage($textForWhatsApp, $contact, 'assistant');
            $contact->update(['resolved_chat' => 0]);

            // Atualiza user_id do contato caso estiver com modo campanha ativo:
            if ($this->campaignActive() == 1) {
                $contact->update(['user_id' => auth()->user()->id]);
            }

            if ($replyToId) {
                $parentMsg = Message::find($replyToId);
                if ($parentMsg) {
                    $message->reply_data = [
                        'username' => $parentMsg->is_message_by_contact ? $contact->name : 'Você',
                        'value'    => $parentMsg->value,
                        'type'     => $parentMsg->header_image ? 'image' : ($parentMsg->header_document ? 'document' : 'text')
                    ];
                }
            }

            // 6. Retorne a mensagem original (com <br>) para a sua tela
            return response()->json([
                'message' => $message,
                'messagetime' => $message->created_at->format('Y-m-d H:i:s'),
                'status' => true,
                'errMsg' => '',
            ]);

        }
    }

    public function sendQuickMessageToContact(Request $request, Contact $contact)
    {

        $company_id = session('company_id');

        if ($contact->is_oficial == 0) {
            $templateId = TemplatesEvo::where('company_id', $company_id)
            ->where('id', $request->message)->first()->id;
            $type = TemplateChannelsEnum::WHATSAPP_EVOLUTION->value;
        }

        if ($contact->is_oficial == 1) {
            $templateId = TemplatesMeta::where('company_id', $company_id)
            ->where('id', $request->message)->first()->id;
            $type = TemplateChannelsEnum::WHATSAPP_OFICIAL->value;
        }

        if ($templateId) {
            SendTemplateMessage::dispatch(
                $contact->id,
                $templateId,
                null,
                $type
            );

            return response()->json([
                'status' => true,
                'message' => 'Mensagem enviada com sucesso',
            ]);
        }
        else {
            return response()->json([
                'status' => false,
                'message' => 'Mensagem nao encontrada',
            ]);
        }

    }

    public function sendImageMessageToContact(Request $request, Contact $contact)
    {
        $file = $request->file('image');
        if (!$file) {
            return response()->json([
                'status' => false,
                'errMsg' => 'Nenhum arquivo enviado',
            ], 400);
        }

        $mime = $file->getMimeType();

        if (str_starts_with($mime, 'video/')) {
            $messageType = "VIDEO";
            if(is_null($file) || round($file->getSize() / (1024 * 1024), 2) >= 16)
            {
                throw new \Exception('O tamanho do vídeo deve ser de até 16 MB');
            }
        } elseif (str_starts_with($mime, 'image/')) {
            $messageType = "IMAGE";
            if(is_null($file) || round($file->getSize() / (1024 * 1024), 2) >= 5)
            {
                throw new \Exception('O tamanho da imagem deve ser de até 5 MB');
            }
        } else {
            return response()->json([
                'status' => false,
                'errMsg' => 'Tipo de arquivo não suportado',
            ], 400);
        }

        if (config('settings.use_s3_as_storage', false)) {
            $path = $file->store('uploads/media/send/' . $contact->company_id, 's3');
            $fileUrl = Storage::disk('s3')->url($path);
        } else {
            $path = $file->store(null, 'public_media_upload');
            $fileUrl = Storage::disk('public_media_upload')->url($path);
        }
        $replyToId = $request->input('reply_to_message_id', null);
        $message = Message::create([
            "contact_id" => $contact->id,
            "company_id" => $contact->company_id,
            "header_image" => $messageType == "IMAGE" ? $fileUrl : "",
            "header_video" => $messageType == "VIDEO" ? $fileUrl : "",
            "header_text" => '',
            "footer_text" => '',
            "buttons" => "[]",
            "is_message_by_contact" => false,
            "is_campign_messages" => false,
            "status" => 0,
            "message_type" => 2,
            "user_id" => auth()->user()->id,
            "fb_message_id" => null,
            "step" => 3,
            "reply_to_message_id" => $replyToId
        ]);

        if ($contact->is_instagram) {
            (new SendMessageService)->sendMessageToInstagram($message, $contact);
        } else {
            (new SendMessageService)->sendMessageToWhatsApp($message, $contact);
        }

        (new ThreadService)->addContactMsgToThread($contact, "MIDIA ENVIADA PARA O USUÁRIO", 'assistant');
        $contact->update(['resolved_chat' => 0]);

        // Atualiza user_id do contato caso estiver com modo campanha ativo:
        if ($this->campaignActive() == 1) {
            $contact->update(['user_id' => auth()->user()->id]);
        }

        return response()->json([
            'message' => $message,
            'messagetime' => $message->created_at->format('Y-m-d H:i:s'),
            'status' => true,
            'errMsg' => '',
        ]);
    }

    public function sendDocumentMessageToContact(Request $request, Contact $contact)
    {
        /**
         * Contact id
         * Message
         */
        $fileURL = "";
        if(is_null($request->file) || round($request->file->getSize() / (1024 * 1024), 2) >= 5)
        {
            throw new \Exception('O tamanho do documento deve ser de até 30 MB');
        }
        if (config('settings.use_s3_as_storage', false)) {
            //S3 - store per company
            $file = $request->file;
            $originalName = $file->getClientOriginalName();
            $filename = pathinfo($originalName, PATHINFO_FILENAME);
            $extension = $file->getClientOriginalExtension();
            $name = $filename . '.' . $extension;
            $path = $file->storeAs('uploads/media/send/' . $contact->company_id . '/medias', $name, [
                        'disk' => 's3',
                        'visibility' => null
                    ]);

            $fileURL = Storage::disk('s3')->url($path);
        } else {
            //Regular
            $path = $request->file->store(null, 'public_media_upload',);
            $fileURL = Storage::disk('public_media_upload')->url($path);
        }
        $replyToId = $request->input('reply_to_message_id', null);
        $message = Message::create([
            "contact_id" => $contact->id,
            "company_id" => $contact->company_id,
            "header_document" => $fileURL,
            "header_text" => '',
            "footer_text" => '',
            "buttons" => "[]",
            "is_message_by_contact" => false,
            "is_campign_messages" => false,
            "status" => 0,
            "message_type" => 2,
            "user_id" => auth()->user()->id,
            "fb_message_id" => null,
            "step" => 3,
            "reply_to_message_id" => $replyToId
        ]);

        if ($contact->is_oficial == 0) {
            (new SendMessageService)->sendMessageToWhatsApp($message, $contact);
        }

        if ($contact->is_oficial == 1) {
            (new SendMessageServiceMeta)->sendMessageToOficialWPP($message, $contact);
        }
        (new OpenAiHelper)->addThreadMessage("foto", $contact, 'assistant');
        $contact->update(['resolved_chat' => 0]);

        // Atualiza user_id do contato caso estiver com modo campanha ativo:
        if ($this->campaignActive() == 1) {
            $contact->update(['user_id' => auth()->user()->id]);
        }

        return response()->json([
            'message' => $message,
            'messagetime' => $message->created_at->format('Y-m-d H:i:s'),
            'status' => true,
            'errMsg' => '',
        ]);
    }

    public function convertAudio($audioUrl, $path)
    {
        try {
            $ffmpeg = FFMpeg::create();
            $audioFile = $ffmpeg->open($audioUrl);
            if(str_contains($path, '.mp4')){
                $formatmp3 = new Mp3();
                $storagePath = str_replace('.mp4','.mp3', $path);
                $fullPath = Storage::disk('temp_audios')->path(basename($storagePath));
                $audioFile->save($formatmp3, $fullPath);
                Storage::disk('s3')->put($storagePath, file_get_contents($fullPath));
                $fullPath = Storage::disk('temp_audios')->delete(basename($storagePath));
                $audioUrl = Storage::disk('s3')->url($storagePath);
                $audioFile = $ffmpeg->open($audioUrl);
                $storagePath = str_replace('.mp3','.ogg',$storagePath);
                $audioFile->addFilter(new SimpleFilter(['-c:a', 'libopus']));
                $formatmp3 = new OpusFormat();
            }
            if(str_contains($path, '.webm')){
                $formatmp3 = new OpusFormat();
                $audioFile->filters()->clip(
                    TimeCode::fromSeconds(1)
                );
                $audioFile->addFilter(new SimpleFilter(['-c:a', 'libopus']));
                $storagePath = str_replace('.webm','.ogg',$path);
            }
            $fullPath = Storage::disk('temp_audios')->path(basename($storagePath));
            $audioFile->save($formatmp3, $fullPath);
            $fileName = $storagePath;
            Storage::disk('s3')->put($fileName, file_get_contents($fullPath));
            $fullPath = Storage::disk('temp_audios')->delete(basename($storagePath));
            return Storage::disk('s3')->url($fileName);
        } catch (\Exception $e) {
            dump($e);
        }
    }

    public function convertAudioToWav($audioUrl, $path)
    {
        try {
            $ffmpeg = FFMpeg::create();
            $audioFile = $ffmpeg->open($audioUrl);
            $storagePath = preg_replace('/\.[^.]+$/', '.wav', $path);
            $fullPath = Storage::disk('temp_audios')->path(basename($storagePath));

            $format = new Wav();
            $audioFile->addFilter(new SimpleFilter(['-acodec', 'pcm_s16le']));
            $audioFile->save($format, $fullPath);

            Storage::disk('s3')->put($storagePath, file_get_contents($fullPath));
            Storage::disk('temp_audios')->delete(basename($storagePath));

            return Storage::disk('s3')->url($storagePath);
        } catch (\Exception $e) {
            throw $e;
        }
    }

    public function sendAudioMessageToContact(Request $request, Contact $contact)
    {
        /**
         * Contact id
         * Audio File
         */
        if(is_null($request->audio) || round($request->audio->getSize() / (1024 * 1024), 2) >= 16)
        {
            throw new \Exception('O tamanho do audio deve ser de até 16 MB');
        }

        $audioUrl = $request->audio ?? "";

        if ($audioUrl != "") {
            if (config('settings.use_s3_as_storage', false)) {
                // S3 - store per company
                $path = $request->audio->store('uploads/media/send/' . $contact->company_id, 's3');
                $audioUrl = Storage::disk('s3')->url($path);

            } else {
                // Regular local storage
                $path = $request->audio->store(null, 'public_media_upload');
                $audioUrl = Storage::disk('public_media_upload')->url($path);
            }
        }

        if($contact->is_oficial)
        {
            $audioUrl = $this->convertAudio($audioUrl, $path);
        }

         if($contact->is_instagram)
        {
            $audioUrl = $this->convertAudioToWav($audioUrl, $path);
        }

        $messageType = "AUDIO";

        $message = Message::create([
            "contact_id" => $contact->id,
            "company_id" => $contact->company_id,
            "header_audio" => $messageType == "AUDIO" ? $audioUrl : "",
            "header_text" => '',
            "footer_text" => '',
            "buttons" => "[]",
            "is_message_by_contact" => false,
            "is_campign_messages" => false,
            "status" => 0,
            "message_type" => 2,
            "user_id" => auth()->user()->id,
            "fb_message_id" => null,
            "step" => 3,
        ]);

        if ($contact->is_instagram) {
            (new SendMessageService)->sendMessageToInstagram($message, $contact);
        }

        if ($contact->is_oficial == 0) {
            (new SendMessageService)->sendMessageToWhatsApp($message, $contact);
        }

        if ($contact->is_oficial == 1) {
            (new SendMessageServiceMeta)->sendMessageToOficialWPP($message, $contact);
        }

        (new ThreadService)->addContactMsgToThread($contact, "ÁUDIO ENVIADO PARA O USUÁRIO", 'assistant');
        $contact->update(['resolved_chat' => 0]);

        // Atualiza user_id do contato caso estiver com modo campanha ativo:
        if ($this->campaignActive() == 1) {
            $contact->update(['user_id' => auth()->user()->id]);
        }

        return response()->json([
            'message' => $message,
            'messagetime' => $message->created_at->format('Y-m-d H:i:s'),
            'status' => true,
            'errMsg' => '',
        ]);
    }

    public function getKanbanList()
    {
        $kanbanList = KanbanList::get();
        $niche = Company::with('niche')
                        ->where('id', session('company_id'))
                        ->first()
                        ->niche
                        ->name;

        return response()->json([
            'status' => true,
            'message' => 'Kanban List updated successfully',
            'data' => $kanbanList,
            'niche' => $niche
        ]);
    }

    public function getKanbanColumnList()
    {
        $kanbanColumnList = KanbanBoard::where('company_id', session('company_id'))->first()->columns;

        return response()->json([
            'status' => true,
            'message' => 'Kanban Column List updated successfully',
            'data' => $kanbanColumnList,
        ]);
    }

    public function getKanbanStatus(Contact $contact)
    {
        $kanban = KanbanTask::where('contact_id', $contact->id)->first();
        return response()->json([
            'status' => true,
            'message' => 'Kanban Status updated successfully',
            'data' => $kanban,
        ]);
    }

    public function getKanbanColumnStatus(Contact $contact) {
        $kanban = KanbanColumnContacts::where('contact_id', $contact->id)->first();

        return response()->json([
            'status' => true,
            'message' => 'Kanban Status updated successfully',
            'data' => $kanban,
        ]);
    }

    public function setKanbanStatus(Request $request, Contact $contact)
    {
        $kanbanStatus = $request->input('kanbanStatus');
        $statusEnum = KanbanListStatus::from((int)$kanbanStatus);
        $newListId = $statusEnum->value;

        $task = KanbanTask::where('contact_id', $contact->id)->first();

        if ($task && $task->list_id != $newListId) {

            $oldListId = $task->list_id;

            $task->update(['list_id' => $newListId]);

            try {
                $company = Company::find(session('company_id'));

                $previousKanbanList = KanbanList::findOrFail($oldListId);
                $nextKanbanList = KanbanList::findOrFail($newListId);

                (new KanbanHistoryService())->createHistory(
                    $contact->id,
                    $company->id,
                    $previousKanbanList,
                    $nextKanbanList
                );
            } catch (\Throwable $th) {
                Log::channel('kanban-task')->warning('Falha ao registrar histórico para contato ' . $contact->id . ': ' . $th->getMessage());
            }
        }
        $company = $company ?? Company::find(session('company_id'));
        if ($company && $company->integration_clinica_ryka == IntegrationClinicaRyka::INTEGRATED && !is_null($contact->clinica_ryka_id)) {
            (new ActionIntegrationService)->updateActionContactIntegration($contact, $statusEnum);
        }

        return response()->json([
            'status' => true,
            'message' => 'Kanban Status updated successfully',
        ]);
    }

    public function setKanbanColumnStatus(Request $request, Contact $contact)
    {
        $kanbanColumnStatus = $request->input('kanbanColumnStatus');

        $existContact = KanbanColumnContacts::where('contact_id', $contact->id)
            ->update(['kanban_column_id' => $kanbanColumnStatus]);

        if (!$existContact) {
            KanbanColumnContacts::create([
                'contact_id' => $contact->id,
                'kanban_column_id' => $kanbanColumnStatus
            ]);
        }

        return response()->json([
            'status' => true,
            'message' => 'Kanban Status updated successfully',
        ]);
    }

    public function setChannel(Request $request, Contact $contact)
    {
        if ($request->channel == 0) {
            $telefone = $contact->phone;

            // Remove tudo que não é número
            $telefone = preg_replace('/\D/', '', $telefone);

            // Adiciona 9 se tiver 10 dígitos (DDD + número sem 9)
            if (strlen($telefone) === 10) {
                $telefone = substr($telefone, 0, 2) . '9' . substr($telefone, 2);
            }

            $contact->phone = $telefone . '@s.whatsapp.net';
            $contact->is_oficial = 0;
            $contact->save();
        }

        if ($request->channel == 1) {
            $telefone = $contact->phone;
            $telefone = preg_replace('/\D/', '', $telefone);
            dump($telefone);
            if (strlen($telefone) === 11 && substr($telefone, 2, 1) === '9') {
                $telefone = substr($telefone, 0, 2) . substr($telefone, 3);
            }

            $contact->phone = $telefone;
            $contact->is_oficial = 1;
            $contact->save();
        }

        return response()->json([
            'status' => true,
            'message' => 'Canal atualizado com sucesso',
        ]);
    }

    public function updateName(Request $request, $id)
    {
        // 1. Validação básica
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        // 2. Busca o chat (verificando se o usuário tem permissão)
        $chat = Contact::findOrFail($id);

        // 3. Atualiza e salva
        $chat->name = $request->name;
        $chat->save();

        // 4. Retorna uma resposta de sucesso
        return response()->json([
            'message' => 'Nome atualizado com sucesso!',
            'chat' => $chat
        ]);
    }

}
