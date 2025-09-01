<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TeamPlayer extends Model
{
    use HasFactory;

    protected $table = 'team_players';

    protected $fillable = [
        'user_id',
        'team_id',
        'coach_id',
        'profile_img',
        'date_of_birth',
        'weight',
        'height',
        'role',
        'jersey_number',
        'age_category_id',
        'weight_category_id',
        'gender_category_id',
        'preferred_position',
        'blood_group',
        'aadhar_number',
        'country_id',
        'state_id',
        'city_id',
        'player_type_id',
        'player_style',
    ];
}
