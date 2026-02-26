<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Establishment extends Model
{
    use HasFactory;
    protected $fillable = [
        'company_id',
        'name',
        'country',
        'country_id',
        'neighborhood',
        'pix_key',
        'state',
        'city',
        'street',
        'number',
        'complement',
        'remote',
        'presence',
    ];

    public function agenda(): HasOne
    {
        return $this->HasOne(EstablishmentAgenda::class);
    }

   public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }
}
