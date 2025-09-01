<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactUs extends Model
{
    protected $table = 'contact_us';

    protected $fillable = [
       'organizer_id',
       'name',
       'email',
       'address',
       'contact_no',
       'status'
    ];

   
}
