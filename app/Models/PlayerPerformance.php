<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlayerPerformance extends Model
{
    use HasFactory;

    protected $fillable = [
        'match_id',
        'player_match_id',
        'player_id',
        'team_id',
        'minutes_played',
        'rating',
        'is_man_of_match',
        'metrics',
        'special_awards',
        'score',
    ];


    
   
}
