<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactNotes extends Model
{
    use HasFactory;

    protected $table = 'contact_notes';
    protected $fillable = [
        'contact_id',
        'notes'
    ];

    public function contact()
    {
        return $this->belongsTo(Contact::class);
    }

    public function getTimelineDateAttribute()
    {
        return $this->created_at;
    }
}
