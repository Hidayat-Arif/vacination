<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class regional extends Model
{
    protected $table = 'regionals';

    protected $fillable = [
        'province',
        'district'
    ];
}
