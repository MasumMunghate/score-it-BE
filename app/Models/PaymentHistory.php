<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentHistory extends Model
{
    protected $table = 'payment_histories';
    protected $fillable = [
        'payment_id',
        'user_id',
        'status',
        'change_at',
        'note',
    ];

    protected $casts = [
        'payment_data' => 'array',
    ];
}
