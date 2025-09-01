<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MatchRound extends Model
{
  protected $table = 'match_rounds';

  protected $fillable = [
    'match_id',
    'round_number',
    'round_name',
    'team1_score',
    'team2_score',
    'duration',
    'is_completed',
  ];
 
}
