<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FollowUpByKanbanColumnStatus extends Model
{
    use HasFactory;

    protected $table = 'follow_up_by_kanban_column_status';

    public $fillable = [
        'kanban_column_id',
        'follow_up_messages_id',
    ];

    public function kanbanColumn()
    {
        return $this->belongsTo(KanbanColumn::class, 'kanban_column_id');
    }

    public function followUpMessage()
    {
        return $this->belongsTo(FollowUpMessage::class, 'follow_up_messages_id');
    }
   
}
