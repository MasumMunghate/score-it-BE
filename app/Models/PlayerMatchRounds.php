<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlayerMatchRounds extends Model
{
    protected $table = 'player_match_rounds';

    protected $fillable = [
        'player_match_id',
        'winner_id',
        'updated_by',
        'round_name',
        'round_number',
        'player1_score',
        'player2_score',
        'status',
        'started_at',
        'ended_at',
    ];
}

