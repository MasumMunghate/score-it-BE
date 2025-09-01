<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Event extends Model
{
    protected $table = 'events';

    protected $fillable = [
        'organizer_id',
        'uuid',
        'sport_id',
        'event_name',
        'start_date',
        'end_date',
        'location',
        'description',
        'banner_url',
        'reason',
        'start_time',
        'end_time',
        'status',
    ];

   
}
