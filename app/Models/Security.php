<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Security extends Model
{
    protected $table = 'security';

    protected $fillable = [
       'organizer_id',
       'content',
    ];
}
