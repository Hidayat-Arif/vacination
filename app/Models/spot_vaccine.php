<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class spot_vaccine extends Model
{
    protected $table = 'spot_vaccines';

    protected $fillable = [
        'spot_id',
        'vaccine_id',
    ];
}
