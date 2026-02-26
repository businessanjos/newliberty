<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KanbanBoard extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'name',
        'company_id',
        'pipeline_id'
    ];

    protected $table = 'kanban_board';

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function columns()
    {
        return $this->hasMany(KanbanColumn::class, 'kanban_board_id');
    }
}
