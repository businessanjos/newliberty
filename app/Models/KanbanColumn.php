<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KanbanColumn extends Model
{
    use HasFactory;
    protected $table = 'kanban_column';
    protected $fillable = [
        'kanban_board_id',
        'instructions',
        'description',
        'color',
        'order',
        'is_conversion',
    ];

    public function kanbanBoard()
    {
        return $this->belongsTo(KanbanBoard::class);
    }

    public function kanbanColumnContacts()
    {
        return $this->hasMany(KanbanColumnContacts::class, 'kanban_column_id');
    }

    public function history()
    {
        return $this->morphMany(KanbanHistory::class, 'previous_column');
    }
}
