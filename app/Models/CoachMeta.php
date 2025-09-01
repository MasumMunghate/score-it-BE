<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CoachMeta extends Model
{
    protected $table = 'coach_meta';

    protected $fillable = [
        'uuid',
        'user_id',
        'designation',
        'organizer_id',
        'height',
        'weight',
        'gender',
        'assign_team',
        'profile_img',
        'date_of_birth',
        'overall_experiance',
        'state_id',
        'city_id',
        'country_id',
        'status'
    ];
   
}
