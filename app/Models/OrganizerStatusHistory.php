<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrganizerStatusHistory extends Model
{
    use HasFactory;

    protected $table = 'organizer_status_history';

    protected $fillable = [
        'user_id',
        'organizer_id',
        'status',
        'date',
    ];
}
