<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserAgendaDay extends Model
{
    use HasFactory;

    public $fillable = [
        'index',
        'user_agenda_id',
        'start',
        'end',
        'period'
    ];
}
