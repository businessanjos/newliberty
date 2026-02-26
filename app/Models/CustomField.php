<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomField extends Model
{
    use HasFactory;

     protected $fillable = [
        'label',
        'type',
        'options',
        'company_id',
    ];

    protected $casts = [
        'options' => 'array',
    ];
    
    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function getFormattedTypeAttribute()
    {
        $types = [
            'text' => 'Texto Curto',
            'textarea' => 'Texto Longo',
            'number' => 'Número',
            'date' => 'Data',
            'select' => 'Seleção (Dropdown)',
        ];

        return $types[$this->type] ?? $this->type;
    }
}
