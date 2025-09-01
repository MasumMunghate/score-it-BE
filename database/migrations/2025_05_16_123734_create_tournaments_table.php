<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tournaments', function (Blueprint $table) {
            $table->id(); 
            $table->bigInteger('event_id');
            $table->bigInteger('organizer_id');
            $table->bigInteger('tornaments_formats_id')->nullable();
            $table->string('tournament_type')->nullable();
            $table->string('name');
            $table->string('banner_img')->nullable();
            $table->bigInteger('sport_id');
            $table->enum('fixture_format', [
                'knockout',
                'double_elimination',
                'round_robin',
                'double_round_robin',
                'league_cum_knockout',
                'ladder',
                'swiss',
                'pool_play',
                'consolation',
                'placement'
            ]);
            $table->string('location')->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->json('settings')->nullable()->comment('Sport-specific rules');
            $table->decimal('discount')->default(0.00);
            $table->decimal('fee',)->default(0.00);
            $table->bigInteger('max_teams')->nullable();
            $table->bigInteger('min_players_per_team')->nullable();
            $table->bigInteger('max_players_per_team')->nullable();
            $table->date('registration_deadline')->nullable();
            $table->boolean('is_registration_open')->default(true);
            $table->enum('status', [
                'UPCOMING',
                'ENROLLING',
                'IN_PROGRESS',
                'COMPLETED',
                'CANCELLED'
            ])->default('UPCOMING');
            $table->bigInteger('winner_team_id')->nullable();
            $table->bigInteger('runner_up_team_id')->nullable();
            $table->bigInteger('third_place_team_id')->nullable();
            $table->timestamps();

           
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tournaments');
    }
};
