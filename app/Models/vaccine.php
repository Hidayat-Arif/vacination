<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class vaccine extends Model
{
    protected $table = 'vaccines';

    protected $fillable = [
        'name'
    ];
}
