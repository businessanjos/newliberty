<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FollowUpRuleDays extends Model
{
    use HasFactory;

    public $fillable = [
        'index',
        'company_id',
        'start',
        'end'
    ];
}
