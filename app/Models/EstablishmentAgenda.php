<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class EstablishmentAgenda extends Model
{
    use HasFactory;

    protected $fillable = [
        "establishment_id",
        "scheduling_duration",
        "google_id",
        "scheduling_antecedence",
        "scheduling_max_days",
        "cancelling_antecedence"
    ];

    public function establishmentAgendaDays(): HasMany
    {
        return $this->hasMany(EstablishmentAgendaDay::class);
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(EstablishmentAgAppointment::class);
    }

    public function establishment()
    {
        return $this->belongsTo(Establishment::class);
    }
}
