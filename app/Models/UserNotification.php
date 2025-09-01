<?php

namespace App\Models;
use App\Models\UserNotification;
use Illuminate\Database\Eloquent\Model;

class UserNotification extends Model
{
    protected $table = 'notifications';

    protected $fillable = [
        'sender_id',
        'receiver_id',
        'type',
        'reference_id',
        'title',
        'message',
        'is_read',
        'redirect_url',
    ];
}
