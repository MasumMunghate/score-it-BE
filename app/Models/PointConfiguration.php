<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PointConfiguration extends Model
{
    use HasFactory;

    protected $fillable = [
        'tournament_id',
        'win_points',
        'draw_points',
        'loss_points',
        'bonus_rules',
        'tiebreaker_rules',
    ];

}
