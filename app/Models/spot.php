<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class spot extends Model
{
    protected $table = 'spots';

    protected $fillable = [
        'regional_id',
        'name',
        'address',
        'serve',
        'capacity'  
    ];
}
