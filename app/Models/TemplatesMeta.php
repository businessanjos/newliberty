<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TemplatesMeta extends Model
{
    use HasFactory;

    protected $table = 'templates_meta';

    protected $fillable = [
        'description',
        'reason',
        'status',
        'meta_id',
        'meta_name',
        'meta_category',
        'header_text',
        'header_format',
        'header_midia',
        'header_midia_meta_id',
        'body_text',
        'footer_text',
        'buttons',
        'meta_status',
        'template_types_id',
        'company_id',
        'user_id',
    ];

    protected $casts = [
        'buttons' => 'array',
    ];

    public function user() : BelongsTo
    {
        return $this->BelongsTo(User::class, 'user_id');
    }

    public function templateType() : BelongsTo
    {
        return $this->BelongsTo(TemplateType::class, 'template_types_id');
    }
}
