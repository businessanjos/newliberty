<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class CompanyNiche extends Model
{
    use HasFactory;

    protected $table = 'company_niches';

    protected $guarded = [];

    public function personalities()
    {
        return $this->belongsToMany(Personalitie::class, 'personalities_niches', 'niche_id', 'personality_id');
    }
}
