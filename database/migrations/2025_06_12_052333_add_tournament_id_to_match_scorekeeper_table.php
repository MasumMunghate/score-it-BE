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
        Schema::table('match_scorekeeper', function (Blueprint $table) {
            $table->bigInteger('tournament_id')->nullable()->after('match_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('match_scorekeeper', function (Blueprint $table) {
            $table->dropColumn('tournament_id');
        });
    }
};
