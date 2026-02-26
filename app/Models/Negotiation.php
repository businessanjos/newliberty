<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Negotiation extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'estimated_value',
        'kanban_type',
        'kanban_id',
        'kanban_column_type',
        'kanban_column_id',
        'user_id',
        'company_id',
        'contact_id',
        'observations',
        'lost_reason_negotiation_id',
        'lost_notes',
        'pipedrive_deal_id'
    ];

    public function kanban(): MorphTo
    {
        return $this->morphTo();
    }

    public function kanban_column(): MorphTo
    {
        return $this->morphTo();
    }

    public function contact(): BelongsTo
    {
        return $this->belongsTo(Contact::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'negotiation_products')
                    ->withTimestamps();
    }

    public function lost_reason_negotiation(): BelongsTo
    {
        return $this->belongsTo(LostReasonNegotiation::class);
    }

    public function kanbanColumnContact(): HasOne
    {
        return $this->hasOne(KanbanColumnContacts::class, 'negotiation_id');
    }

    public function kanbanTask(): HasOne
    {
        return $this->hasOne(KanbanTask::class, 'negotiation_id');
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }
}
