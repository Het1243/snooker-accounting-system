<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FrameLog extends Model
{
    // Laravel ko batana padega ki hamari table ka naam 'frames_log' hai
    protected $table = 'frames_log';

    // Kaun-kaun se columns mein data frontend se aayega
    protected $fillable = ['user_id',  'table_name', 'amount', 'frames_count'];
}