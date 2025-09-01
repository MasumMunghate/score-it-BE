<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;


class Matches extends Model
{
    use HasFactory;

    protected $table = 'matches';

    protected $fillable = [
        'uuid',
        'tournament_id',
        'round_id',
        'group_id',
        'match_type',
        'team1_id',
        'team2_id',
        'winner_team_id',
        'is_bye',
        'status',
        'scheduled_at',
        'started_at',
        'ended_at',
        'venue',
        'referee_id',
        'is_draw',
        'notes',
        'start_date_time',
        'end_date_time',
    ];
    public const STATUSES = [
        'SCHEDULED',
        'LIVE',
        'COMPLETED',
        'CANCELLED',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($match) {

            $tableName = 'matches';
            $columnName = 'uuid';
            do {
                // Generate a new UUID
                $uuid = Str::uuid();
            } while (!isUniqueUuid($uuid, $tableName, $columnName));

            $match->uuid = $uuid;
        });
    }


 
}
