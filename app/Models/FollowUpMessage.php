<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FollowUpMessage extends Model
{
    use HasFactory;

    public $fillable = [
        'follow_up_rule_id',
        'media_id',
        'templates_evo_id',
        'templates_meta_id',
        'time',
        'journey_id',
        'status',
    ];

    public function media()
    {
        return $this->belongsTo(UploadMedia::class, 'media_id');
    }


    public function followUpRule(): HasMany
    {
        return $this->hasMany(FollowUpRule::class, 'id', 'follow_up_rule_id');
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class, 'follow_up_by_tags', 'follow_up_messages_id', 'tag_id');
    }

    public function followUpByTags()
    {
        return $this->hasMany(FollowUpByTags::class, 'follow_up_messages_id');
    }

    public function followUpByKanbanStatus()
    {
        return $this->hasMany(FollowUpByKanbanStatus::class, 'follow_up_messages_id');
    }

     public function followUpByKanbanColumnStatus()
    {
        return $this->hasMany(FollowUpByKanbanColumnStatus::class, 'follow_up_messages_id');
    }

    public function journey()
    {
        return $this->belongsTo(Journey::class, 'journey_id');
    }

}
