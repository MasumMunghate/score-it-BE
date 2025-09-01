<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMatchScoreHistoriesTable extends Migration
{
    public function up()
    {
        Schema::create('match_score_histories', function (Blueprint $table) {
            $table->id();

            // Match and participant info
            $table->bigInteger('match_id');
            $table->bigInteger('team_id')->nullable();
            $table->bigInteger('player_id');

            // Score tracking
            $table->integer('score_delta');
            $table->integer('total_score');

            // Metadata
            $table->bigInteger('updated_by')->nullable();
            $table->time('game_time')->nullable();

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('match_score_histories');
    }
}
