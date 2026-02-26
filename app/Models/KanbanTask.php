<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Contacts\Models\Contact;

class KanbanTask extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'kanban_tasks';

    public $fillable = [
        'contact_id',
        'order',
        'user_id',
        'list_id',
        'negotiation_id'
    ];

    public function contact() : BelongsTo
    {
        return $this->belongsTo(Contact::class, 'contact_id', 'id');
    }

    public function company() : BelongsTo
    {
        return $this->belongsTo(Company::class, 'user_id', 'id');
    }

    public function list() : BelongsTo
    {
        return $this->belongsTo(KanbanList::class, 'list_id', 'id');
    }

    public function negotiation()
    {
        return $this->belongsTo(Negotiation::class, 'negotiation_id');
    }
}
