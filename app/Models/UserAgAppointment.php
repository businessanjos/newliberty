<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Modules\Contacts\Models\Contact;

class UserAgAppointment extends Model
{
    use HasFactory;

    protected $fillable = [
        "contact_id",
        "user_agenda_id",
        "google_id",
        "start",
        "end",
        "message_sent",
        "status",
        "modality",
        "schedule_clinica_ryka_id"
    ];

    public function contact()
    {
        return $this->belongsTo(Contact::class);
    }

    public function agenda()
    {
        return $this->belongsTo(UserAgenda::class, 'user_agenda_id');
    }
}
