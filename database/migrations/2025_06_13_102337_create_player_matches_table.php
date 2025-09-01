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
        Schema::create('player_matches', function (Blueprint $table) {
            $table->id();

            // Match context
            $table->bigInteger('match_id')->nullable();
            $table->bigInteger('scorekeeper_id')->nullable();
            $table->bigInteger('tournament_id');
            $table->bigInteger('round_id');
            $table->bigInteger('fixture_format_id');

            // Participants
            $table->bigInteger('player1_id');
            $table->bigInteger('player2_id');
            $table->bigInteger('team1_id');
            $table->bigInteger('team2_id');

            // Scoring & result
            $table->integer('player1_score')->default(0);
            $table->integer('player2_score')->default(0);
            $table->bigInteger('winner_player_id');
            $table->boolean('is_draw')->default(false);

            // Sport-specific fields
            $table->bigInteger('weight_category_id');
            $table->bigInteger('age_category_id');
            $table->bigInteger('gender_participation_id');
            $table->bigInteger('bout_type_id');
            $table->boolean('challenge_round_called')->default(false);
            $table->boolean('challenge_round_success')->nullable();

            // Metadata
            $table->integer('match_order')->default(0);
            $table->enum('status', ['PENDING', 'IN_PROGRESS', 'COMPLETED', 'CANCELLED'])->default('PENDING');
            $table->dateTime('start_time')->nullable();
            $table->dateTime('end_time')->nullable();
            $table->text('remarks')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('player_matches');
    }
};
