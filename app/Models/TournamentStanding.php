<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TournamentStanding extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'tournament_id',
        'team_id',
        'group_id',
        'matches_played',
        'matches_won',
        'matches_lost',
        'matches_drawn',
        'points',
        'bonus_points',
        'total_points',
        'score_for',
        'score_against',
        'score_difference',
    ];

}
