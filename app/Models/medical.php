<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class medical extends Model
{
    protected $table = 'medicals';

    protected $fillable = [
        'spot_id',
        'user_id',
        'role',
        'name',        
    ];
}
