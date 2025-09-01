<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MatchScore extends Model
{
    protected $table = 'match_scores';
    
    protected $fillable = [
        'match_id',
        'player_match_id',
        'team_id',
        'round_id',
        'player_id',
        'score',
        'score_details'
        // Don't include timestamps in fillable
    ];

    protected $casts = [
        'score_details' => 'array'
    ];
    
    
    
}