<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Kanban extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'kanban';

    public $fillable = [
        'title',
        'description',
        'user_id',
        'niche_id'
    ];

    protected static function booted(): void
    {
        static::created(function ($kanban) {
            $lists = array(
                array('title' => 'Todos os contatos', 'order' => 1, 'color' => 'success', 'kanban_id' => $kanban->id, 'user_id' => $kanban->user_id, 'niche_id' => $kanban->niche_id),
                array('title' => 'Agendamento',       'order' => 2, 'color' => 'primary', 'kanban_id' => $kanban->id, 'user_id' => $kanban->user_id, 'niche_id' => $kanban->niche_id),
                array('title' => 'Consulta',          'order' => 3, 'color' => 'info',    'kanban_id' => $kanban->id, 'user_id' => $kanban->user_id, 'niche_id' => $kanban->niche_id),
                array('title' => 'Follow up',         'order' => 4, 'color' => 'warning', 'kanban_id' => $kanban->id, 'user_id' => $kanban->user_id, 'niche_id' => $kanban->niche_id),
            );

            foreach ($lists as $list) {
                KanbanList::create([
                    'title' => $list['title'],
                    'order' => $list['order'],
                    'color' => $list['color'],
                    'kanban_id' => $list['kanban_id'],
                    #'user_id' => $list['user_id'],
                    'niche_id' => $list['niche_id'],
                ]);
            }
        });
    }

    public function kanban() : BelongsTo
    {
        return $this->belongsTo(Kanban::class, 'kanban_id', 'id');
    }

    public function user() : BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function niche() : BelongsTo
    {
        return $this->belongsTo(CompanyNiche::class, 'niche_id', 'id');
    }
}
