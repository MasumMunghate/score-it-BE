<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CountryList extends Model
{
    protected $table = 'countries'; 

    protected $fillable = ['name', 'countryCode', 'status'];


    public function setNameAttribute($value)
    {
        $this->attributes['name'] = ucfirst($value);
    }

    public function getNameAttribute($value)
    {
        return ucfirst($value);
    }
    
}
