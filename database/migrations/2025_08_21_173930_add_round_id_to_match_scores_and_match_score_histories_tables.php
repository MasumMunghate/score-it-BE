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
        Schema::table('match_scores', function (Blueprint $table) {
            $table->bigInteger('round_id')->nullable()->after('team_id');
        });

        Schema::table('match_score_histories', function (Blueprint $table) {
            $table->bigInteger('round_id')->nullable()->after('team_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
      Schema::table('match_scores', function (Blueprint $table) {
            $table->dropColumn('round_id');
        });

        Schema::table('match_score_histories', function (Blueprint $table) {
            $table->dropColumn('round_id');
        });
    }
};
