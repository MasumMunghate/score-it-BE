<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventGenderParticipation extends Model
{
    protected $table = 'event_gender_participation';

    protected $fillable = [
        'event_id',
        'gender_participation_id',
        'status',
    ];

    
}
