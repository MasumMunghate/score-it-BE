<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrganizerEntryTypes extends Model
{
    protected $table = 'organizer_entry_types';

    protected $fillable = [
        'organizer_sport_id',
        'entry_type_id',
        'organizer_id',
        'status'
    ];

}
