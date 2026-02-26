<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LostReasonNegotiation extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'lost_reason_negotiations';

    public $fillable = [
        'company_id',
        'description'
    ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }
}
