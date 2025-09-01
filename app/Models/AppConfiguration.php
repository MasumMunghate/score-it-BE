<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppConfiguration extends Model
{
    protected $table = 'app_configuration';

    protected $fillable = [
        'key',
        'value',
        'organizer_id',
        'status'
    ];
}
