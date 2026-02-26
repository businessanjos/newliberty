<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Journey extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'status',
        'company_id'
    ];

    public function followUpMessages()
    {
        return $this->hasMany(FollowUpMessage::class)
        ->orderBy('time', 'asc');
    }

}
