<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScorekeeperMeta extends Model
{
    protected $table = 'scorekeeper_meta';

    // Fields that are mass assignable
    protected $fillable = [
        'designation',
        'user_id',
        'organizer_id',
        'date_of_birth',
        'gender',
        'blood_group',
        'address_1',
        'address_2',
        'country_id',
        'state_id',
        'city_id',
        'pincode',
        'profile_img',
        'status',
    ];
       
}
