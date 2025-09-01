<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TermConditions extends Model
{
    protected $table = 'term_conditions';

    protected $fillable = [
       'organizer_id',
       'term_conditions',
       'status'
    ];
}
