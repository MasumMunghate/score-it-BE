<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventEntryType extends Model
{
    protected $table = 'event_entry_type';

    protected $fillable = [
        'event_id',
        'entry_type_id',
        'status',
    ];


        // Define relationship with Event
    
}
