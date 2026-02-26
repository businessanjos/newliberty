<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Company;
use App\Models\User;
use App\Models\Contact;
use App\Models\TemplatesEvo;
use App\Models\TemplatesMeta;
use App\Models\EstablishmentAgAppointment;

class Reminder extends Model
{
    use HasFactory;

    protected $fillable = [
        "description",
        "company_id",
        "user_id",
        "status",
        "template_evo_id",
        "template_meta_id",
        "establishment_ag_appointment_id",
        "user_ag_appointment_id",
        "hours_before",
        "days_before",
        "schedule_at",
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function contact()
    {
        return $this->belongsTo(Contact::class);
    }
    public function templatesEvo()
    {
        return $this->belongsTo(TemplatesEvo::class, 'template_evo_id');
    }

    public function templatesMeta()
    {
        return $this->belongsTo(TemplatesMeta::class, 'template_meta_id');
    }


    public function appointment()
    {
        return $this->belongsTo(EstablishmentAgAppointment::class, 'establishment_ag_appointments_id');
    }

}
