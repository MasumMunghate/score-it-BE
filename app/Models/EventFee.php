<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventFee extends Model
{
    protected $table = 'event_fees';

    protected $fillable = [
        'event_id',
        'overall_discount',
        'event_fee_combination_id',
        'status',
    ];
}
