<?php

namespace Modules\Contacts\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class City extends Model {

    use HasFactory;

    protected $table = 'cities';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'state_id',
    ];

     /**
     * Gets the state that the city belongs to.
     *
     * @return BelongsTo
     */
    public function state(): BelongsTo {
        return $this->belongsTo(State::class);
    }
}
