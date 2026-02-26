<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Contacts\Models\Contact;

class ContactsTags extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = "contacts_tags";
    protected $fillable = [
        'contact_id',
        'tag_id',
    ];

    public function contact()
    {
        return $this->belongsTo(Contact::class);
    }
    public function tag()
    {
        return $this->belongsTo(Tag::class);
    }

}
