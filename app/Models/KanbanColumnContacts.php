<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Modules\Contacts\Models\Contact;

class KanbanColumnContacts extends Model
{
    use HasFactory;

    protected $table = 'kanban_column_contacts';

    protected $fillable = [
        'kanban_column_id',
        'contact_id',
        'negotiation_id'
    ];

    public function kanbanColumn()
    {
        return $this->belongsTo(kanbanColumn::class);
    }

    public function contact()
    {
        return $this->belongsTo(Contact::class);
    }

    public function negotiation()
    {
        return $this->belongsTo(Negotiation::class, 'negotiation_id');
    }
}
