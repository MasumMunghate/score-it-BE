<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TournamentWeightCategory extends Model
{
    use HasFactory;

    protected $table = 'tournament_weight_categories';

    protected $fillable = [
        'tournament_id',
        'weight_category_id',
    ];
    
    public function weightCategory()
    {
        return $this->belongsTo(WeightCategories::class, 'weight_category_id');
    }
}
