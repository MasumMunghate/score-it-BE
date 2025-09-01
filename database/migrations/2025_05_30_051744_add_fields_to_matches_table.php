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
            $table->boolean('is_bye')->default(false)->after('winner_player_id');
            $table->unsignedBigInteger('weight_category_id')->nullable()->after('is_bye');
            $table->unsignedBigInteger('age_category_id')->nullable()->after('weight_category_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('matches', function (Blueprint $table) {
            $table->dropColumn(['is_bye', 'weight_category_id', 'age_category_id']);
        });
    }
};
