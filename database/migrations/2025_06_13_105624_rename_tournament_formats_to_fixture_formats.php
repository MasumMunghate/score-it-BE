<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::rename('tournament_formats', 'fixture_formats');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::rename('fixture_formats', 'tournament_formats');
    }
};
