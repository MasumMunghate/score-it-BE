<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventWeightCategory extends Model
{
    protected $table = 'event_weight_categories';

    protected $fillable = [
        'event_id',
        'weight_category_id',
        'status',
    ];
}
