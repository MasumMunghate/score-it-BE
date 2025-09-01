<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('player_match_rounds', function (Blueprint $table) {
            // Primary Key
            $table->id();

            // Round Details
            $table->string('round_name');
            $table->bigInteger('round_number')->unsigned();
            $table->bigInteger('player1_score')->default(0);
            $table->bigInteger('player2_score')->default(0);
            
            // Status Tracking
            $table->enum('status', ['SCHEDULED', 'LIVE', 'COMPLETED', 'CANCELLED'])->default('SCHEDULED');
            $table->string('started_at')->nullable();
            $table->string('ended_at')->nullable();
            
            // Timestamps
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('player_match_rounds');
    }
};
