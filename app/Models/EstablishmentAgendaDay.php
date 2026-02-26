<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EstablishmentAgendaDay extends Model
{
    use HasFactory;

    public $fillable = [
        'index',
        'establishment_agenda_id',
        'start',
        'end',
        'period'
    ];
}
