<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactNetwork extends Model
{
    use HasFactory;
    protected $table = 'contact_network';
    protected $fillable = [
        'contact_id',
        'network',
        'user'
    ];
    
    public function contact()
    {
        return $this->belongsTo(Contact::class);
    }
}
