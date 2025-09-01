<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TournamentAgeCategory extends Model
{
    use HasFactory;

    protected $table = 'tournament_age_categories';

    protected $fillable = [
        'tournament_id',
        'age_category_id',
    ];

 
}
