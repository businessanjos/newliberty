<?php

namespace Modules\Wpbox\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Scopes\CompanyScope;
use Database\Factories\MessageFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\AggregatedMessageUser;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Modules\Contacts\Models\Contact;

class Message extends Model
{
   // use SoftDeletes;
   use HasFactory;

    protected $table = 'messages';
    public $guarded = [];


    protected static function newFactory()
    {

        return MessageFactory::new();
    }


    public function contact()
    {
        return $this->belongsTo(Contact::class);
    }
    public function campaign()
    {
        return $this->belongsTo(Campaign::class,'campaign_id','id','wa_campaings');
    }

    public function aggMsg() : BelongsTo
    {
        return $this->belongsTo(AggregatedMessageUser::class, 'aggregated_message_user_id', 'id');
    }

    public function user() : HasOne
    {
        return $this->hasOne(User::class, 'id', 'user_id');
    }

    protected static function booted(){
        static::addGlobalScope(new CompanyScope);

        static::creating(function ($model){
           $company_id=session('company_id',null);
            if($company_id){
                $model->company_id=$company_id;
            }
        });
    }

    public function replyToMessage()
    {
        return $this->belongsTo(Message::class, 'reply_to_message_id', 'id');
    }

    public function replyToFbMessage()
    {
        return $this->belongsTo(Message::class, 'reply_fb_message_id', 'fb_message_id');
    }

}
