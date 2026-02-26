<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NotificationTemplate extends Model
{
    use HasFactory;

    protected $table = 'notifications_templates';

    public $fillable = [
        'template_meta_id',
        'time'
    ];

    public function templateMeta()
    {
        return $this->belongsTo(TemplatesMeta::class);
    }
}
