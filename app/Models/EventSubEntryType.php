<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventSubEntryType extends Model
{
    protected $table = 'event_sub_entry_types';

    protected $fillable = [
        'event_id',
        'sub_entry_type_id',
        'entry_type_id',
        'status',
    ];

        

    
}
