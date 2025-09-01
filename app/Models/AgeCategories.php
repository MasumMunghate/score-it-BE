<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgeCategories extends Model
{
    protected $table = 'age_categories';

    protected $fillable = [
       'title',
       'min_age',
       'max_age',
       'status'
    ];
}
