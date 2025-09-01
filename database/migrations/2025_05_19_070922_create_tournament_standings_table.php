<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTournamentStandingsTable extends Migration
{
    public function up()
    {
        Schema::create('tournament_standings', function (Blueprint $table) {
            $table->id();

            $table->bigInteger('tournament_id');
            $table->bigInteger('team_id');
            $table->bigInteger('group_id')->nullable();
            $table->integer('matches_played')->nullable();
            $table->integer('matches_won')->nullable();
            $table->integer('matches_lost')->nullable();
            $table->integer('matches_drawn')->nullable();
            $table->integer('points')->nullable();
            $table->integer('bonus_points')->nullable();
            $table->integer('total_points')->nullable();
            $table->integer('score_for')->nullable();
            $table->integer('score_against')->nullable();
            $table->integer('score_difference')->nullable();
            $table->timestamps();
          
        });
    }

    public function down()
    {
        Schema::dropIfExists('tournament_standings');
    }
}
