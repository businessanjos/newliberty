<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Modules\Contacts\Models\Contact;

class KanbanHistory extends Model
{
    use HasFactory;

    protected $table = 'kanban_history';

    protected $fillable = [
        'company_id',
        'contact_id',
        'previous_column_type',
        'previous_column_id',
        'next_column_type',
        'next_column_id',
    ];


    public function previousColumn()
    {
        return $this->morphTo();
    }

    public function nextColumn()
    {
        return $this->morphTo();
    }

    public function contact()
    {
        return $this->belongsTo(Contact::class);
    }
}
