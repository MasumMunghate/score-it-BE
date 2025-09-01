<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrganizerPayoutDetails extends Model
{
    protected $table = 'organizer_payout_details';
    protected $fillable = [
        'organizer_id',
        'payout_method',
        'account_holder_name',
        'bank_name',
        'branch_name',
        'account_type',
        'account_number',
        'ifsc_code',
        'upi_id',
        'is_primary',
        'is_verified',
        'status',
    ];

}
