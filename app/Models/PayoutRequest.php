<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PayoutRequest extends Model
{
    protected $table = 'payout_requests';
    protected $fillable = [
        'organizer_id',
        'organizer_payout_details_id',
        'requested_amount',
        'status',
        'admin_remark',
        'requested_at',
    ];
}