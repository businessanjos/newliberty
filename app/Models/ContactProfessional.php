<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactProfessional extends Model
{
    use HasFactory;
    protected $table = 'contact_professional';
    protected $fillable = [
        'enterprise',
        'role',
        'observations',
        'contact_id'
    ];
    
    public function contact()
    {
        return $this->belongsTo(Contact::class);
    }

}
