<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubEntryType extends Model
{
    protected $table = 'sub_entry_types';

    protected $fillable = [
       'sport_id',
       'entry_type_id',
       'title',
       'status'
    ];
}

