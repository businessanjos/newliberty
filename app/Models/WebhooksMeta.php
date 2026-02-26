<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WebhooksMeta extends Model
{
    use HasFactory;

    protected $table = 'webhooks_meta';

    protected $fillable = [
        'id',
        'headers',
        'body',
    ];

    protected $casts = [
        'headers' => 'array',
        'body' => 'array'
    ];

}
