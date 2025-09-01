<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TournamentTeamPlayers extends Model
{
    use HasFactory;

    protected $table = 'tournament_team_players';

    protected $fillable = [
        'tournament_id',
        'team_id',
        'team_player_id',
        'user_id',
        'status',
        'jersey_number',
        'meta_data',
        
    ];

}
