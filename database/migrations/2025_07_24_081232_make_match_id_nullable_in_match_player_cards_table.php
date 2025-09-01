<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('match_player_cards', function (Blueprint $table) {
            $table->Integer('match_id')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('match_player_cards', function (Blueprint $table) {
            $table->Integer('match_id')->change();
        });
    }
};
