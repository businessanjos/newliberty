<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class UserAgenda extends Model
{
    use HasFactory;

    protected $fillable = [
        "user_id",
        "scheduling_duration",
        "google_id",
        "scheduling_antecedence",
        "scheduling_max_days",
        "cancelling_antecedence"
    ];

    public function userAgendaDays(): HasMany
    {
        return $this->hasMany(UserAgendaDay::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(UserAgAppointment::class);
    }

    public function establishment()
    {
        return $this->belongsTo(Establishment::class);
    }
}
