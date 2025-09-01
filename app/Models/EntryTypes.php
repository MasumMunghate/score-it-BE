<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany; // ✅ Import this

class EntryTypes extends Model
{
    protected $table = 'entry_types';

    protected $fillable = [
        'sport_id',
        'title',
        'status'
    ];

   
}
