<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class vaccination extends Model
{
    protected $table = 'vaccinations';

    protected $fillable = [
        'dose',
        'date',
        'society_id',
        'spot_id',
        'vaccine_id',
        'doctor_id',
        'officer_id'
    ];
}
