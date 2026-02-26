<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactAddress extends Model
{
    use HasFactory;
    protected $table = 'contact_address';
    protected $fillable = [
        'zip_code',
        'street',
        'number',
        'complement',
        'city',
        'district',
        'contact_id',
        'state_id',
    ];
    
    public function contact()
    {
        return $this->belongsTo(Contact::class);
    }
}
