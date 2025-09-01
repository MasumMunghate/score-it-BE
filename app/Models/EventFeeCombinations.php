<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventFeeCombinations extends Model
{
    protected $table = 'event_fee_combinations';

    protected $fillable = [
        'event_id',
        'discounts_offers',
        'age_variant_id',
        'weight_variant_id',
        'entry_type_id',
        'fee_amount',
        'status',
    ];

}
