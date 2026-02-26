<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Objection extends Model
{
    use HasFactory;

    protected $fillable = [
        'objection',
        'response',
        'company_id',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

}
