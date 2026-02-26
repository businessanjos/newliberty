<?php

namespace Modules\Wpbox\Models;

use App\Helpers\OpenAiHelper;
use Illuminate\Database\Eloquent\Model;

use function Ramsey\Uuid\v1;

class ReplyFile extends Model
{
   // use SoftDeletes;
    
    protected $table = 'reply_files';

    protected $guarded = []; 

    protected static function booted(){
        static::deleting(function ($model) {
            (new OpenAiHelper)->deleteFile($model);
        });
    }

    public function reply()
    {
        return $this->belongsTo(Reply::class);
    }

}
