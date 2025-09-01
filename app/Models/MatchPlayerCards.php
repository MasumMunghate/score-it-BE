<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MatchPlayerCards extends Model
{
    protected $table = 'match_player_cards';

    protected $fillable = [
       'tournament_id',
       'match_id',
       'team_id',
       'tournament_team_player_id', // This contains user_id
       'card_type_id',
       'is_main_card',
       'assigned_by',
    ];

    
}





