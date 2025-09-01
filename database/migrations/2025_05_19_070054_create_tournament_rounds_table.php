<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTournamentRoundsTable extends Migration
{
    public function up()
    {
        Schema::create('tournament_rounds', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('tournament_id');
            $table->string('name');
            $table->enum('round_type', ['GROUP', 'KNOCKOUT', 'QUALIFIER', 'FINAL']);
            $table->integer('round_number');
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->timestamps();

        });
    }

    public function down()
    {
        Schema::dropIfExists('tournament_rounds');
    }
}
