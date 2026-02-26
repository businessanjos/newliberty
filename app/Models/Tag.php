<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Contacts\Models\Contact;

class Tag extends Model
{
    use HasFactory, SoftDeletes;

    const M = '0';
    const O = '0';
    const S = '0';
    const A = '0';
    const I = '0';

    protected $fillable = [
        'name',
        'color',
        'company_id',
        'keyword',
        'context',
        'ia_atribute',
        'type',
        'replaceable',
        'created_by',
        'clinica_ryka_id',
        'distribution_automatic',
        'ia_checked'
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function contactsTags()
    {
        return $this->hasMany(ContactsTags::class);
    }

    public function contacts()
    {
        return $this->belongsToMany(Contact::class, 'contacts_tags', 'tag_id', 'contact_id');
    }

    public function followUpMessages()
    {
        return $this->belongsToMany(FollowUpMessage::class, 'follow_up_by_tags', 'tag_id', 'follow_up_message_id');
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'tags_users_distribution', 'tag_id', 'user_id');
    }

    public function getTimelineDateAttribute()
    {
        return $this->pivot ? $this->pivot->created_at : $this->created_at;
    }
}
