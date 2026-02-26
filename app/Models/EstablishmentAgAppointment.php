<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Modules\Contacts\Models\Contact;

class EstablishmentAgAppointment extends Model
{
    use HasFactory;

    protected $fillable = [
        "contact_id",
        "establishment_agenda_id",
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
        return $this->belongsTo(EstablishmentAgenda::class, 'establishment_agenda_id');
    }
}
