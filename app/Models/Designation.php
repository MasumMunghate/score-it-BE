<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Designation extends Model
{
    protected $table = 'designations';

    // Define the fields that are mass assignable
    protected $fillable = [
        'name',
        'status',
    ];

    public function organizers()
    {
        return $this->hasMany(Organizer::class);
    }
}
