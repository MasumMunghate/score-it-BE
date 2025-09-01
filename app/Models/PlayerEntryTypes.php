<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlayerEntryTypes extends Model
{
    protected $table = 'player_entry_types';

    protected $fillable = [
       'team_player_id',
       'entry_type_id',
       'status',
    ];

}
