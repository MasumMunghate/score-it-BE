<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasterEventFormat extends Model
{
    protected $table = 'master_event_formats';

    protected $fillable = ['title', 'status'];
}
