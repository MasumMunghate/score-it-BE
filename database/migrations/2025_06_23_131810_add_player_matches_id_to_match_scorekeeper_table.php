<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('match_scorekeeper', function (Blueprint $table) {
            $table->unsignedBigInteger('player_matches_id')->after('match_id')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('match_scorekeeper', function (Blueprint $table) {
            $table->dropColumn('player_matches_id');
        });
    }
};
