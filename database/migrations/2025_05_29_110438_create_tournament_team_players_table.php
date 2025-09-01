<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTournamentTeamPlayersTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tournament_team_players', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('tournament_id');
            $table->bigInteger('team_id');
            $table->bigInteger('team_player_id');
            $table->bigInteger('user_id'); 
            $table->enum('status', ['ACTIVE', 'OPTIONAL', 'BENCHED', 'INJURED'])->default('ACTIVE');
            $table->integer('jersey_number')->nullable();
            $table->json('meta_data')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tournament_team_players');
    }
}