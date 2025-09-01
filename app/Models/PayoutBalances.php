<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PayoutBalances extends Model
{
    protected $table = 'payout_balances';
    protected $fillable = [
        'organizer_id',
        'payout_request_id',
        'total_earned',
        'total_paid',
        'current_balance',
    ];

}
