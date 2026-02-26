<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class KanbanList extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'kanban_lists';

    public $fillable = [
        'title',
        'order',
        'kanban_id',
        'user_id',
    ];

    public function kanban(): HasOne
    {
        return $this->hasOne(Kanban::class, 'id', 'kanban_id');
    }

    public function user(): HasOne
    {
        return $this->hasOne(User::class, 'id', 'user_id');
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(KanbanTask::class, 'list_id', 'id')->orderBy('updated_at', 'desc');
    }

    public function history()
    {
        return $this->morphMany(KanbanHistory::class, 'previous_column');
    }

    public function visibleTasks()
    {
        $query = $this->tasks();
        $user = auth()->user();

        if (!$user->hasRole('admin')) {
            $company = Company::where('user_id', $user->id)->first();
            $query->where('user_id', $company->id);
        }

        return $query->orderByDesc('updated_at')->get();
    }

    public function followUpMessages()
    {
        return $this->belongsToMany(FollowUpMessage::class, 'follow_up_by_kanban_status', 'list_id', 'follow_up_message_id');
    }
}
