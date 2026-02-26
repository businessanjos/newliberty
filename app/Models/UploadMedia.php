<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UploadMedia extends Model
{
    use HasFactory;

    protected $fillable = [
        'media',
        'description',
        'type',
        'company_id',
        'image_name',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }
}
