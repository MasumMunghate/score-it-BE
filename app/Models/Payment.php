<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $table = 'payments';
    // Fields that are mass assignable
    protected $fillable = [
        'user_id',
        'event_id',
        'payment_for',
        'payment_status',
        'billing_type',
        'active_date',
        'expiry_date',
        'transaction_id',
        'invoice_id',
        'amount',
        'tournament_id',
        'meta_data',
        'payment_mode',
    ];
}
