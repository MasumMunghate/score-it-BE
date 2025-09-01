<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePointConfigurationsTable extends Migration
{
    public function up()
    {
        Schema::create('point_configurations', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('sport_id');
            $table->integer('win_points')->nullable();
            $table->integer('draw_points')->nullable();
            $table->integer('loss_points')->nullable();
            $table->json('bonus_rules')->nullable();
            $table->json('tiebreaker_rules')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('point_configurations');
    }
}
