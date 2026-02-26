<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Modules\Wpbox\Models\Message;

class AggregatedMessageUser extends Model
{
    use HasFactory;

    protected $fillable = [
        'contact_id',
        'step',
        'run_id',
        'response_id',
        'tries',
        'is_oficial'
    ];

    public function lastMessage() : HasOne
    {
        return $this->hasOne(Message::class)->orderBy('created_at', 'desc')->limit(1);
    }

    public function messages() : HasMany
    {
        return $this->hasMany(Message::class);
    }

    public function gptMessage(): HasOne
    {
        return $this->hasOne(Message::class)->where('ai_bot_has_replied', 1);
    }
}
