<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MatchScoreHistories extends Model
{
    protected $table = 'match_score_histories'; 

    protected $fillable = [
        'match_id',
        'team_id',
        'round_id',
        'player_id',
        'score_delta',
        'total_score',
        'updated_by',
        'game_time',
    ];

    
}
