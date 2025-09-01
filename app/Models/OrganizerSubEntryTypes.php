<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrganizerSubEntryTypes extends Model
{
    protected $table = 'organizer_sub_entry_types';

    protected $fillable = [
        'organizer_entry_type_id',
        'sub_entry_type_id',
        'organizer_id',
        'status'
    ];
}
