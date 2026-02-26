<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Wpbox\Models\Message;

class FollowUp extends Model
{
    use HasFactory;

    protected $fillable = [
        'status',
        'contact_id'
    ];

    public function messages() : HasMany
    {
        return $this->hasMany(Message::class);
    }
}
