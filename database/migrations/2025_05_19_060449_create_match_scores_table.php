<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMatchScoresTable extends Migration
{
    public function up()
    {
        Schema::create('match_scores', function (Blueprint $table) {
            $table->id();

            $table->bigInteger('match_id');
            $table->bigInteger('team_id')->nullable();    
            $table->bigInteger('player_id')->nullable();  

            $table->integer('score')->default(0);
            $table->json('score_details')->nullable();

            $table->timestamp('created_at')->nullable();

           
        });
    }

    public function down()
    {
        Schema::dropIfExists('match_scores');
    }
}
