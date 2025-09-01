<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePlayerPerformancesTable extends Migration
{
    public function up()
    {
        Schema::create('player_performances', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('match_id');
            $table->bigInteger('player_id');
            $table->bigInteger('team_id');
            $table->integer('minutes_played')->default(0);
            $table->decimal('rating',)->nullable();
            $table->boolean('is_man_of_match')->default(0);
            $table->json('metrics')->nullable();
            $table->json('special_awards')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('player_performances');
    }
}
