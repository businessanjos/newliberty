<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PersonalitiesNiche extends Model
{
    use HasFactory;

    protected $fillable = [
        'personality_id',
        'niche_id',
    ];
}
