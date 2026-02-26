<?php

namespace Modules\Contacts\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class State extends Model {

    use HasFactory;

    protected $table = 'states';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'shortname',
        'country_id'
    ];

    /**
     * Gets the country that the state belongs to.
     *
     * @return BelongsTo
     */
    public function country(): BelongsTo {
        return $this->belongsTo(Country::class);
    }

    /**
     * Gets the state cities.
     *
     * @return HasMany
     */
    public function cities(): HasMany {
        return $this->hasMany(City::class);
    }
}
