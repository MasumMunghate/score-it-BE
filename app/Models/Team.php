<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use NunoMaduro\Collision\Adapters\Phpunit\State;

class Team extends Model
{
    use HasFactory;

    protected $fillable = [
        'uuid',
        'organizer_id',
        'name',
        'email',
        'contact_no',
        'short_code',
        'logo',
        'sport_id',
        'coach_id',
        'city_id',
        'state_id',
        'country_id',
        'status',
        'owner_id',
        'team_since'
    ];
}
