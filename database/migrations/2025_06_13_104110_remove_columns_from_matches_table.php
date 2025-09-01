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
        Schema::table('matches', function (Blueprint $table) {
            $table->dropColumn([
                'player1_id',
                'player2_id',
                'winner_player_id',
                'weight_category_id',
                'age_category_id',
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('matches', function (Blueprint $table) {
            $table->unsignedBigInteger('player1_id')->nullable();
            $table->unsignedBigInteger('player2_id')->nullable();
            $table->unsignedBigInteger('winner_player_id')->nullable();
            $table->unsignedBigInteger('weight_category_id')->nullable();
            $table->unsignedBigInteger('age_category_id')->nullable();
        });
    }
};
