<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class AssignScorekeeper extends Model
{
    protected $table = 'assign_scorekeepers';

    protected $fillable = [
        'scorekeeper_id',
        'event_id',
        'status'
    ];

    public function scorekeeper()
    {
        return $this->hasOne(ScorekeeperMeta::class, 'user_id', 'scorekeeper_id');
    }
    public function user()
    {
        return $this->hasOne(User::class, 'id', 'scorekeeper_id');
    }


    public function event()
    {
        return $this->belongsTo(Event::class, 'event_id', 'id');
    }
    

    
}
