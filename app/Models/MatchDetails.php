<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MatchDetails extends Model
{
    use HasFactory;

    protected $table = 'match_details';

    protected $fillable = [
        'match_id',
        'player_match_id',
        'start_date',
        'end_date',
        'time',
        'location',
        'youtube_link',
        'round',
        'status',
    ]; 

}
