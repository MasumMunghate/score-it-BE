<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventAgeCategory extends Model
{
    protected $table = 'event_age_categories';

    protected $fillable = [
        'event_id',
        'age_category_id',
        'status',
    ];
}
