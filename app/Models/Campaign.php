<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Modules\Contacts\Models\Contact;

class Campaign extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'description',
        'start',
        'end',
        'status',
        'template_meta_id',
        'template_evo_id',
        'user_id',
        'company_id'
    ];

    public function contacts() : BelongsToMany
    {
        return $this->BelongsToMany(Contact::class)->as('contact_campaign_status')->withPivot('status', 'updated_at')->withTimestamps();
    }

    public function template() : BelongsTo
    {
        return $this->BelongsTo(TemplatesMeta::class, 'template_meta_id');
    }

    public function template_evo() : BelongsTo
    {
        return $this->BelongsTo(TemplatesEvo::class, 'template_evo_id');
    }
}
