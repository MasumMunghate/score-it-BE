<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Organizer extends Model
{
    protected $table = 'organizers';

    // Fields that are mass assignable
    protected $fillable = [
        'user_id',
        'organization_name',
        'sport_ids',
        'address',
        'organization_logo',
        'designation_id',
        'blood_group',
        'organization_committee',
        'referee',
        'status',
        'reason',
        'is_white_lable'
    ];

    public function designation()
    {
        return $this->belongsTo(Designation::class, 'designation_id');
    }
   
}
