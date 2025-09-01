<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMatchRoundsTable extends Migration
{
    public function up()
    {
        Schema::create('match_rounds', function (Blueprint $table) {
            $table->id();

            $table->bigInteger('match_id');
            $table->integer('round_number');
            $table->string('round_name', 100)->nullable();
            $table->integer('team1_score')->nullable();
            $table->integer('team2_score')->nullable();
            $table->integer('duration')->nullable(); 
            $table->boolean('is_completed')->default(0);

            $table->timestamps(); 

           
        });
    }

    public function down()
    {
        Schema::dropIfExists('match_rounds');
    }
}
