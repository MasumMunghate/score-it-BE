<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EventRegistration extends Model
{
    protected $table = 'event_registration';

    protected $fillable = [
       'event_id',
       'player_id',
       'event_fee_id',
       'payment_id',
       'status',
       'payment_payload', 
    ];

    
}
