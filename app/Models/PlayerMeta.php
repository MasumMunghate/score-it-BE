<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlayerMeta extends Model
{
    protected $table = 'player_meta';

    protected $fillable = [
        'user_id', 
        'coach_name', 
        'gender', 
        'address',
        'city_id', 
        'state_id', 
        'country_id', 
        'district',
        'zip_code',
        'aadhar_card_number',
        'age', 
        'blood_group',
        'weight',
        'height', 
        'date_of_birth', 
        'profile_img',
        
    ];
   
}
