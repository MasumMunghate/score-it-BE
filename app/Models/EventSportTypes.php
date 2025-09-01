<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventSportTypes extends Model
{
    protected $table = 'event_sport_types';

    protected $fillable = [
        'event_id',
        'sport_type_id',
        'status'
    ];
   
}
