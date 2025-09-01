<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sport extends Model
{
    protected $table = 'sports';

    // Fields that are mass assignable
    protected $fillable = [
        'name', 
        'icon',
        'is_bout_type',
        'status',
    ];
  
}
