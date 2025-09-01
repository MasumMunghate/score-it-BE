<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FixtureFormat extends Model
{
    protected $table = 'fixture_formats';

    protected $fillable = [
       'name',
    ];
}
