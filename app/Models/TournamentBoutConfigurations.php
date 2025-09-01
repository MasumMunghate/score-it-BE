<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TournamentBoutConfigurations extends Model
{
    use HasFactory;

    protected $table = 'tournament_bout_configurations';

    protected $fillable = [
        'tournament_id',
        'bout_type_id',
        'is_enabled',
        'custom_rounds',
        'custom_points_per_round',
        'challenge_round_bonus',
    ];
}
