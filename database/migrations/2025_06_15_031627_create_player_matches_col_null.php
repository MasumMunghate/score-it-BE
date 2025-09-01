<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('player_matches', function (Blueprint $table) {
            // Make fields nullable
            $table->unsignedBigInteger('fixture_format_id')->nullable()->change();
            $table->unsignedBigInteger('winner_player_id')->nullable()->change();
            $table->boolean('is_draw')->nullable()->change();
            $table->boolean('challenge_round_called')->nullable()->change();
            $table->boolean('challenge_round_success')->nullable()->change();
            $table->integer('match_order')->nullable()->change();
            $table->timestamp('start_time')->nullable()->change();
            $table->timestamp('end_time')->nullable()->change();
            $table->text('remarks')->nullable()->change();
            
            // Set default scores to 0
            $table->integer('player1_score')->default(0)->change();
            $table->integer('player2_score')->default(0)->change();
        });
    }

    public function down()
    {
        Schema::table('player_matches', function (Blueprint $table) {
            // Revert nullable fields (optional - only if you need rollback)
            $table->unsignedBigInteger('fixture_format_id')->nullable(false)->change();
            $table->unsignedBigInteger('winner_player_id')->nullable(false)->change();
            $table->boolean('is_draw')->nullable(false)->change();
            $table->boolean('challenge_round_called')->nullable(false)->change();
            $table->boolean('challenge_round_success')->nullable(false)->change();
            $table->integer('match_order')->nullable(false)->change();
            $table->timestamp('start_time')->nullable(false)->change();
            $table->timestamp('end_time')->nullable(false)->change();
            $table->text('remarks')->nullable(false)->change();
            
            // Revert score defaults (optional)
            $table->integer('player1_score')->default(null)->change();
            $table->integer('player2_score')->default(null)->change();
        });
    }
};