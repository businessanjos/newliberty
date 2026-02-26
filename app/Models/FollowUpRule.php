<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FollowUpRule extends Model
{
    use HasFactory;

    public $fillable = [
        'company_id',
        'msgs_interval'
    ];

    public function followUpDays() :HasMany
    {
        return $this->hasMany(FollowUpRuleDays::class);
    }
}
