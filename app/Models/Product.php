<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $table = 'products';

    public $fillable = [
        'company_id',
        'name',
        'price',
        'active'
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }
}
