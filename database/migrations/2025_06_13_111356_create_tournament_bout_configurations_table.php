<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('tournament_bout_configurations', function (Blueprint $table) {
            $table->id();

            $table->bigInteger('tournament_id');
            $table->bigInteger('bout_type_id');

            $table->boolean('is_enabled')->default(true);
            $table->integer('custom_rounds')->nullable();
            $table->integer('custom_points_per_round')->nullable();
            $table->integer('challenge_round_bonus')->nullable();

            $table->unique(['tournament_id', 'bout_type_id'], 'unique_tournament_bout');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tournament_bout_configurations');
    }
};
