<?php

namespace App\Models;

use App\Enums\MessageStatus;
use App\Helpers\OpenAiHelper;
use App\Jobs\OpenAI\SendContactAggMessageToThread;
use App\Models\AggregatedMessageUser;
use App\Models\Campaign;
use App\Models\Company;
use App\Models\ContactsTags;
use App\Models\ContactNotes;
use App\Models\EstablishmentAgAppointment;
use App\Models\FollowUp;
use App\Models\KanbanTask;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Modules\Wpbox\Events\AgentReplies;
use Modules\Wpbox\Events\Chatlistchange;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Scopes\CompanyScope;
use Database\Factories\ContactFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Modules\Wpbox\Models\Message;
use Modules\Wpbox\Models\Reply;
use Modules\Wpbox\Traits\Whatsapp;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Modules\Contacts\Models\Country;
use Modules\Contacts\Models\Field;
use Modules\Contacts\Models\Group;

class Contact extends Model
{
    use HasFactory;
    use SoftDeletes;
    use Whatsapp;

    protected $table = 'contacts';
    public $guarded = [];

    protected $appends = [
        'is_message_by_contact',
        'message_type',
        'follow_up_messages_id',
        'status',
        'message_user_id',
        'message_user_name',
    ];

    protected static function newFactory()
    {

        return ContactFactory::new();
    }

    public function campaigns() : BelongsToMany
    {
        return $this->BelongsToMany(Campaign::class)->withTimestamps();
    }

    public function activeFollowUp(): HasOne
    {
        return $this->hasOne(FollowUp::class)->where('status', 0);
    }

    public function groups()
    {
        return $this->belongsToMany(
            Group::class,
            'groups_contacts',
            'contact_id',
            'group_id'
        );
    }

    public function getCompany()
    {
        return Company::findOrFail($this->company_id);
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function KanbanTasks()
    {
        return $this->hasMany(KanbanTask::class);
    }

    public function appointments()
    {
        return $this->hasMany(EstablishmentAgAppointment::class);
    }

    public function appointmentUsers() {
        return $this->hasMany(UserAgAppointment::class);
    }

    public function fields()
    {
        return $this->belongsToMany(
            Field::class,
            'custom_contacts_fields_contacts',
            'contact_id',
            'custom_contacts_field_id'
        )->withPivot('value');
    }

    public function messages()
    {
        return $this->hasMany(
            Message::class
        )->orderBy('created_at', 'DESC');
    }

    public function country()
    {
        return $this->belongsTo(
            Country::class
        );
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

    public function sendDemoMessage($content, $is_message_by_contact = true, $is_campaign_messages = false, $messageType = "TEXT", $fb_message_id = null)
    {
        //Check that all is set ok

        //Create the messages
        $messageToBeSend = Message::create([
            "contact_id" => $this->id,
            "company_id" => $this->company_id,
            "value" => $messageType == "TEXT" ? $content : "",
            "header_image" => $messageType == "IMAGE" ? $content : "",
            "header_document" => $messageType == "DOCUMENT" ? $content : "",
            "header_video" => $messageType == "VIDEO" ? $content : "",
            "header_location" => $messageType == "LOCATION" ? $content : "",
            "is_message_by_contact" => $is_message_by_contact,
            "is_campign_messages" => $is_campaign_messages,
            "status" => 1,
            "buttons" => "[]",
            "components" => "",
            "fb_message_id" => $fb_message_id
        ]);
        $messageToBeSend->save();
    }

    /**
     * $reply - Reply - The reply to be send
     */
    public function sendReply(Reply $reply)
    {
        //Create the message
        $buttons = [];

        for ($i = 1; $i < 4; $i++) {
            if ($reply->{"button" . $i} != "") {
                $buttons[sizeof($buttons)] = [
                    "type" => "reply",
                    "reply" => [
                        "id" => $reply->{"button" . $i . "_id"},
                        "title" => $reply->{"button" . $i}
                    ]
                ];
            }
        }

        //If buttons is empty array
        $is_cta = false;
        if (sizeof($buttons) == 0) {
            //Check if we have set and not empty button_name and button_url
            if ($reply->button_name &&  $reply->button_name != "" && $reply->button_url && $reply->button_url != "") {
                $is_cta = true;
                $buttons[0] = [
                    "name" => "cta_url",
                    "parameters" => [
                        "display_text" => $reply->button_name,
                        "url" => $reply->button_url
                    ]
                ];
            }
        }

        $messageToBeSend = Message::create([
            "contact_id" => $this->id,
            "company_id" => $this->company_id,
            "value" => $reply->text,
            "header_text" => $reply->header,
            "footer_text" => $reply->footer,
            "buttons" => json_encode($buttons),
            "is_message_by_contact" => false,
            "is_campign_messages" => false,
            "status" => 1,
            "fb_message_id" => null
        ]);
        $messageToBeSend->save();
        if ($is_cta) {
            $messageToBeSend->is_cta = true;
        }

        $this->last_support_reply_at = now();
        $this->is_last_message_by_contact = false;
        $this->sendMessageToWhatsApp($messageToBeSend, $this);
        //Find the user of the company
        $companyUser = Company::findOrFail($this->company_id)->user;
        event(new AgentReplies($companyUser, $messageToBeSend, $this));

        $this->last_message = $this->trimString($reply->text, 40);
        $this->update();

        return $messageToBeSend;
    }

    public function botReply($content, $messageToBeSend)
    {
        if (!$this->user_id) {
            $reply = (new OpenAiHelper)->createThreadMessage($this, $messageToBeSend->value);
            $this->sendMessageToWhatsApp($reply, $this);
            Log::channel('evolution-messages')->warning('Respondido para o evolutionAPI -> ' . json_encode($reply));
            #HandleOpenAiMessage::dispatch($this, $messageToBeSend->value);
        }

        // //Reply bot
        // $textReplies=Reply::where('type','!=',1)->where('company_id',$this->company_id)->get();
        // $replySend=false;
        // foreach ($textReplies as $key => $qr) {
        //     if(!$replySend){
        //         $replySend=$qr->shouldWeUseIt($content,$this);
        //     }
        // }

        // //If no text reply found, look for campaign reply
        // if(!$replySend){
        //     $campaignReplies=Campaign::where('is_bot',1)->where('is_bot_active',1)->where('company_id',$this->company_id)->get();
        //     foreach ($campaignReplies as $key => $cr) {
        //         if(!$replySend){
        //             $replySend=$cr->shouldWeUseIt($content,$this);
        //         }
        //     }
        // }

        // if($replySend){
        //     $messageToBeSend->bot_has_replied=true;
        //     $messageToBeSend->update();
        // }
    }

    private function appendQueueTextMessage($contact, $message)
    {
        Log::channel('evolution-messages')->info('Mensagem adicionada na fila');
        //Cria e adiciona na fila caso não houver uma "Mensagem agregada"
        $aggMsg = AggregatedMessageUser::where('contact_id', $contact->id)->where('step', MessageStatus::RECEIVED)
            ->firstOr(function () use ($contact) {
                $agg = AggregatedMessageUser::create([
                    'contact_id' => $contact->id,
                    'step' => MessageStatus::RECEIVED,
                    'is_oficial' => 1
                ]);

                SendContactAggMessageToThread::dispatch($contact, $agg)->delay(now()->addSeconds(20));

                #HandleOpenAiMessage::dispatch($contact, $agg)->delay(now()->addSeconds(20));
                return $agg;
            });

        //Vincula a um "AggregatedMessageUser" (Um lote de mensagens)
        $message->update(['aggregated_message_user_id' => $aggMsg->id]);
    }

    /**
     * $content- String - The content to be stored, text or link
     * $is_message_by_contact - Boolean - is this a message send by contact - RECEIVE
     * $is_campaign_messages - Boolean - is this a message generated from campaign
     * $messageType [TEXT | IMAGE | VIDEO | DOCUMENT ]
     * $fb_message_id String - The Facebook message ID
     */
    public function sendMessage($content, $is_message_by_contact = true, $is_campaign_messages = false, $messageType = "TEXT", $fb_message_id = null)
    {
        //Check that all is set ok

        //If message is from contact, and fb_message_id is set, check if the message is already in the system
        if ($is_message_by_contact && $fb_message_id) {
            $message = Message::where('fb_message_id', $fb_message_id)->first();

            if ($message) {
                return $message;
            }
        }

        //Create the messages
        $messageToBeSend = Message::create([
            "contact_id" => $this->id,
            "company_id" => $this->company_id,
            "value" => $messageType == "TEXT" ? $content : "",
            "header_image" => $messageType == "IMAGE" ? $content : "",
            "header_document" => $messageType == "DOCUMENT" ? $content : "",
            "header_video" => $messageType == "VIDEO" ? $content : "",
            // "header_audio"=>$messageType=="AUDIO"?$content:"",
            "header_location" => $messageType == "LOCATION" ? $content : "",
            "is_message_by_contact" => 1,
            "is_campign_messages" => $is_campaign_messages,
            "status" => 1,
            "buttons" => "[]",
            "components" => "",
            "fb_message_id" => $fb_message_id,
            'step' => 1
        ]);
        $messageToBeSend->save();

        //Update the contact last message, time etc

        if (!$is_campaign_messages) {
            $this->has_chat = true;
            $this->last_reply_at = now();
            if ($is_message_by_contact) {
                $this->last_client_reply_at = now();
                $this->is_last_message_by_contact = true;

                //Reply bots
                $this->appendQueueTextMessage($this, $messageToBeSend);

                //Notify
                //event(new ContactReplies(auth()->user(),$messageToBeSend,$this));
                event(new Chatlistchange($this->id, $this->company_id));
            }/* else{
                $this->last_support_reply_at=now();
                $this->is_last_message_by_contact=false;
                $this->sendMessageToWhatsApp($messageToBeSend,$this);
                event(new AgentReplies(auth()->user(),$messageToBeSend,$this));
            } */
        }
        $this->last_message = $this->trimString($content, 40);
        $this->update();

        return $messageToBeSend;
    }

    protected static function booted()
    {
        static::addGlobalScope(new CompanyScope);

        static::creating(function ($model) {
            $company_id = session('company_id', null);
            if ($company_id) {
                $model->company_id = $company_id;
            }
        });

        static::created(function ($model) {
            $newThread = (new OpenAiHelper)->createThread();
            $model->external_thread_id = $newThread['id'];

            //Determine the country
            $country_id = $model->getCountryByPhoneNumber($model->phone);
            if ($country_id) {
                $model->country_id = $country_id;
            }
            $model->update();
        });

        static::deleting(function ($contact) {
            $contact->address()->delete();
            $contact->complements()->delete();
            $contact->professional()->delete();
            $contact->networks()->delete();
            $contact->emails()->delete();
            $contact->phones()->delete();
            //$contact->messages()->delete();
            $contact->KanbanTasks()->delete();
            $contact->appointments()->delete();
            $contact->appointmentUsers()->delete();
        });
    }

    private function getCountryByPhoneNumber($phoneNumber)
    {

        if (strpos($phoneNumber, '+') !== 0) {
            $phoneNumber = '+' . $phoneNumber;
        }

        $prefixes = Country::pluck('id', 'phone_code');

        // Use regular expression to extract the prefix
        if (preg_match('/^\+(\d{1})/', $phoneNumber, $matches)) {
            $prefix = $matches[1];

            // Check if the prefix exists in the array
            if (isset($prefixes[$prefix])) {
                return $prefixes[$prefix];
            } else if (preg_match('/^\+(\d{2})/', $phoneNumber, $matches)) {
                $prefix = $matches[1];

                // Check if the prefix exists in the array
                if (isset($prefixes[$prefix])) {
                    return $prefixes[$prefix];
                } else if (preg_match('/^\+(\d{3})/', $phoneNumber, $matches)) {
                    $prefix = $matches[1];

                    // Check if the prefix exists in the array
                    if (isset($prefixes[$prefix])) {
                        return $prefixes[$prefix];
                    }
                }
            }
        }

        return null;
    }

    public function ContactTags()
    {
        return $this->hasMany(ContactsTags::class);
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class, 'contacts_tags', 'contact_id', 'tag_id')
        ->wherePivotNull('deleted_at')->withTimestamps();
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function transferredTo()
    {
        return $this->belongsTo(User::class, 'transferred_to');
    }

    public function address()
    {
        return $this->hasOne(ContactAddress::class);
    }

    public function complements()
    {
        return $this->hasOne(ContactComplements::class, 'contact_id', 'id');
    }

    public function professional()
    {
        return $this->hasOne(ContactProfessional::class);
    }

    public function networks()
    {
        return $this->hasMany(ContactNetwork::class);
    }

    public function phones()
    {
        return $this->hasMany(ContactPhones::class);
    }

    public function emails()
    {
        return $this->hasMany(ContactEmails::class);
    }

    public function customFieldValues()
    {
        return $this->hasMany(ContactCustomFieldValue::class);
    }

    public function contactNotes() {
        return $this->hasMany(ContactNotes::class);
    }

    public function kanbanColumns()
    {
        return $this->belongsToMany(
            \App\Models\KanbanColumn::class,
            'kanban_column_contacts',
            'contact_id',
            'kanban_column_id'
        )->withPivot(['created_at'])
        ->withTimestamps();
    }

    public function latestMessage()
    {
        return $this->hasOne(Message::class, 'contact_id', 'id')->latest('id');
    }

    public function getIsMessageByContactAttribute()
    {
        return optional($this->latestMessage)->is_message_by_contact;
    }

    public function getMessageTypeAttribute()
    {
        return optional($this->latestMessage)->message_type;
    }

    public function getFollowUpMessagesIdAttribute()
    {
        return optional($this->latestMessage)->follow_up_messages_id;
    }

    public function getStatusAttribute()
    {
        return optional($this->latestMessage)->status;
    }

    public function getMessageUserIdAttribute()
    {
        return optional($this->latestMessage)->user_id;
    }

    public function requestTransfer()
    {
        return $this->hasOne(RequestTransfer::class);
    }

    public function getMessageUserNameAttribute()
    {
        return optional($this->latestMessage)->user->name ?? null;
    }
}
