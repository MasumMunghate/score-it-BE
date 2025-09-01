<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;


class Tournament extends Model
{
    use HasFactory;

    protected $table = 'tournaments';

    protected $fillable = [
        'uuid',
        'event_id',
        'organizer_id',
        'tornaments_formats_id',
        'tournament_type',
        'name',
        'banner_img',
        'sport_id',
        'fixture_format_id',
        'location',
        'start_date',
        'end_date',
        'settings',
        'discount',
        'fee',
        'max_teams',
        'min_teams',
        'min_players_per_team',
        'max_players_per_team',
        'registration_deadline',
        'is_registration_open',
        'custom_bout_config_enabled ',
        'status',
        'reason',
        'winner_team_id',
        'runner_up_team_id',
        'third_place_team_id',
        'slug',
    ];

    // protected static function boot()
    // {
    //     parent::boot();

    //     static::creating(function ($match) {

    //         $tableName = 'tournaments';
    //         $columnName = 'uuid';
    //         do {
    //             // Generate a new UUID
    //             $uuid = Str::uuid();
    //         } while (!isUniqueUuid($uuid, $tableName, $columnName));

    //         $match->uuid = $uuid;
    //     });
    // }
      protected static function boot()
    {
        parent::boot();

        // Generate UUID when creating
        static::creating(function ($tournament) {
            $tableName = 'tournaments';
            $columnName = 'uuid';
            do {
                $uuid = Str::uuid();
            } while (!isUniqueUuid($uuid, $tableName, $columnName));

            $tournament->uuid = $uuid;
            
            // Generate slug when creating
            $tournament->slug = $tournament->generateUniqueSlug($tournament->name);
        });

        // Update slug when name changes
        static::updating(function ($tournament) {
            if ($tournament->isDirty('name')) {
                $tournament->slug = $tournament->generateUniqueSlug($tournament->name);
            }
        });
    }

    /**
     * Generate a unique slug for the tournament
     */
    public function generateUniqueSlug($name)
    {
        $slug = Str::slug($name);
        $originalSlug = $slug;
        $count = 1;

        // Check if slug already exists
        while (static::where('slug', $slug)->where('id', '!=', $this->id ?? null)->exists()) {
            $slug = $originalSlug . '-' . $count++;
        }

        return $slug;
    }



    public function tournamentAgeCategory()
    {
        return $this->hasMany(TournamentAgeCategory::class, 'tournament_id');
    }
    public function tournamentWeightCategory()
    {
        return $this->hasMany(TournamentWeightCategory::class, 'tournament_id');
    }
    public function tournamentGenderCategory()
    {
        return $this->hasMany(TournamentGenderParticipation::class, 'tournament_id')->with('gender');
    }
    public function event()
    {
        return $this->belongsTo(Event::class, 'event_id');
    }
    public function tournamentRegistrations()
    {
        return $this->hasMany(TournamentRegistration::class, 'tournament_id');
    }
    public function pointConfigurations()
    {
        return $this->hasMany(PointConfiguration::class, 'tournament_id');
    }

    public function matches()
    {
        return $this->hasMany(Matches::class, 'tournament_id');
    }
    public function organizerId()
    {
        return $this->hasOne(Organizer::class, 'organizer_id');
    }
    public function sport()
    {
        return $this->belongsTo(Sport::class, 'sport_id');
    }

    public function format()
    {
        return $this->belongsTo(MasterEventFormat::class, 'tornaments_formats_id');
    }

   public function organization()
{
    return $this->hasOne(Organizer::class, 'id','organizer_id');
}
    public function rounds()
    {
        return $this->hasMany(TournamentRound::class, 'tournament_id');
    }
    public function registrations()
    {
        return $this->hasMany(TournamentRegistration::class);
    }
    public function fixtureFormat()
    {
        return $this->belongsTo(FixtureFormat::class, 'fixture_format_id');
    }
    public function round()
    {
        return $this->hasMany(MatchRound::class, 'tournament_id');
    }
    public function payments()
    {
        return $this->hasMany(Payment::class, 'tournament_id');
    }

    public function boutTypes()
    {
        return $this->hasMany(BoutTypes::class, 'sport_id');
    }
    public function tournamentTeamPlayers()
{
    return $this->hasMany(TournamentTeamPlayers::class);
}

// if you want team directly (via pivot table)
public function teams()
{
    return $this->belongsToMany(Team::class, 'tournament_team_players', 'tournament_id', 'team_id')->distinct();
}

    

}
