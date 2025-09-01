<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class BoutTypes extends Model
{
    protected $table = 'bout_types';

    protected $fillable = [
        'sport_id',
        'name',
        'default_rounds',
        'default_points_per_round',
        'can_have_challenge_round',
        'is_global',
        'status',
    ];

 
}
