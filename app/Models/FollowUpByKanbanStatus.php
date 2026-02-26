<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FollowUpByKanbanStatus extends Model
{
    use HasFactory;

    protected $table = 'follow_up_by_kanban_status';

    public $fillable = [
        'kanban_list_id',
        'follow_up_messages_id',
    ];

    public function kanbanList()
    {
        return $this->belongsTo(KanbanList::class, 'kanban_list_id');
    }

    public function followUpMessage()
    {
        return $this->belongsTo(FollowUpMessage::class, 'follow_up_messages_id');
    }
   
}
