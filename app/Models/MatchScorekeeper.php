<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MatchScorekeeper extends Model
{
   protected $table = 'match_scorekeeper';

    protected $fillable = [
        'match_id',
        'player_matches_id',
        'tournament_id',
        'scorekeeper_id',
    ];

   

}
