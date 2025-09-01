<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bout_types', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('sport_id');
            $table->string('name')->comment('Under Card, Main Card, Quarterfinal, etc.');
            $table->integer('default_rounds');
            $table->integer('default_points_per_round')->default(1);
            $table->boolean('can_have_challenge_round')->default(false);
            $table->boolean('is_global')->default(false)->comment('Available across all tournaments');
            $table->enum('status', ['ACTIVE', 'INACTIVE'])->default('ACTIVE');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bout_types');
    }
};
