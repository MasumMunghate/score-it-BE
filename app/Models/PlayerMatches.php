<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;


class PlayerMatches extends Model
{
    protected $table = 'player_matches';

    protected $fillable = [
        'uuid',
        'match_id',
        'tournament_id',
        'round_id', // Points to match_rounds.id
        'fixture_format_id',
        'player1_id',
        'player2_id',
        'team1_id',
        'team2_id',
        'player1_score',
        'player2_score',
        'winner_player_id',
        'is_draw',
        'weight_category_id',
        'age_category_id',
        'gender_participation_id',
        'bout_type_id',
        'challenge_round_called',
        'challenge_round_success',
        'match_order',
        'status',
        'start_time',
        'end_time',
        'remarks',
    ];

        protected static function boot()
    {
        parent::boot();

        static::creating(function ($player_match) {
            
        $tableName = 'player_matches';
        $columnName = 'uuid';
        do {
            // Generate a new UUID
            $uuid = Str::uuid();

        } while (!isUniqueUuid($uuid, $tableName, $columnName));

            $player_match->uuid = $uuid;
        });
    }

  
}   