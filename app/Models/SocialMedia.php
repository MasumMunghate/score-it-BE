<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SocialMedia extends Model
{
    protected $table = 'social_media';

    protected $fillable = [
       'social_media',
       'social_media_url',
       'contact_us_id',
       'status',
    ];

 
}
