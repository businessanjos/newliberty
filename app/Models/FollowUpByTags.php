<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FollowUpByTags extends Model
{
    use HasFactory;

    public $fillable = [
        'tag_id',
        'follow_up_messages_id',
    ];

    public function media()
    {
        return $this->belongsTo(UploadMedia::class, 'media_id');
    }

    public function tag()
    {
        return $this->belongsTo(Tag::class, 'tag_id');
    }

    public function followUpMessage()
    {
        return $this->belongsTo(FollowUpMessage::class, 'follow_up_messages_id');
    }

    public function followUpRule(): HasMany
    {
        return $this->hasMany(FollowUpRule::class, 'id', 'follow_up_rule_id');
    }
    
}
