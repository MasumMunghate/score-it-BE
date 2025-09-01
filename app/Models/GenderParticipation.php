<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GenderParticipation extends Model
{
    protected $table = 'gender_participation';

    protected $fillable = [
        'title',
        'status',
    ];
   
}
