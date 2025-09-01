<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WeightCategories extends Model
{
    protected $table = 'weight_categories';

    protected $fillable = [
       'title',
       'min_weight',
       'max_weight',
       'status'
    ];
}
