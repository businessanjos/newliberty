<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class TemplatesEvo extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'templates_evo';

    protected $fillable = [
        'description',
        'status',
        'header_text',
        'header_format',
        'header_midia',
        'body_text',
        'template_types_id',
        'company_id',
        'user_id'
    ];

    public function templateType() : BelongsTo
    {
        return $this->BelongsTo(TemplateType::class, 'template_types_id');
    }

    public function user(): BelongsTo
    {
        return $this->BelongsTo(User::class, 'user_id');
    }


}
