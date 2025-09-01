<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlayerSubEntryTypes extends Model
{
    protected $table = 'player_sub_entry_types';

    protected $fillable = [
       'team_player_id',
       'entry_type_id',
       'sub_entry_type_id',
       'status',
    ];

  

}

