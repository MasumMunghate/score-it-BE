<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $table = 'site_settings';
    protected $fillable = ['organizer_id','key', 'value', 'payment_cycle'];

    public static function getSetting($key)
    {
        return self::where('key', $key)->first();
    }
}

