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
        Schema::table('event_fee_combinations', function (Blueprint $table) {
            $table->renameColumn('event_id', 'event_format_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('event_fee_combinations', function (Blueprint $table) {
            $table->renameColumn('event_format_id', 'event_id');
        });
    }
};
