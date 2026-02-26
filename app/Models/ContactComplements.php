<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactComplements extends Model
{
    use HasFactory;
    protected $table = 'contact_complements';
    protected $fillable = [
        'dob',
        'gender',
        'lead_source',
        'potential_value',
        'contact_id',
        'cpf_cnpj',
    ];
    
    public function contact()
    {
        return $this->belongsTo(Contact::class);
    }

    public function tag()
    {
        return $this->belongsTo(Tag::class, 'lead_source', 'id');
    }
    
}
