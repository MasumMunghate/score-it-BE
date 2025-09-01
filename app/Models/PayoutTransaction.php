<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PayoutTransaction extends Model
{
    protected $table = 'payout_transactions';
    protected $fillable = [
        'payout_request_id',
        'organizer_id',
        'organizer_payout_details_id',
        'amount',
        'transaction_id',
        'method',
        'status',
        'payment_status',
        'proof_url',
        'note',
        'paid_at',
    ];

}
