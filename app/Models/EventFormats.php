<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventFormats extends Model
{
    protected $table = 'event_formats';

    protected $fillable = [
        'event_id',
        'event_format_id',
        'status',
    ];
    

}
