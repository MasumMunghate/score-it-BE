<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrganizerSports extends Model
{
    protected $table = 'organizer_sports';

    protected $fillable = [
       'organizer_id',
      'sport_id',
       'status'
    ];
}
