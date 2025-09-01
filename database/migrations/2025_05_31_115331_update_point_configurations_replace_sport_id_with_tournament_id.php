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
        Schema::table('point_configurations', function (Blueprint $table) {
            // Drop the existing sport_id column
            if (Schema::hasColumn('point_configurations', 'sport_id')) {
                $table->dropColumn('sport_id');
            }

            // Add the new tournament_id column
            $table->unsignedBigInteger('tournament_id')->after('id');

            // Add foreign key constraint (optional)
            $table->foreign('tournament_id')->references('id')->on('tournaments')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('point_configurations', function (Blueprint $table) {
            // Remove tournament_id and its foreign key
            $table->dropForeign(['tournament_id']);
            $table->dropColumn('tournament_id');

            // Restore sport_id column (if needed)
            $table->bigInteger('sport_id')->after('id');
        });
    }
};
