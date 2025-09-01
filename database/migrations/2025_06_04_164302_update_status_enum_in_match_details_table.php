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
        Schema::table('match_details', function (Blueprint $table) {
            // Drop the old status column
            $table->dropColumn('status');
        });

        Schema::table('match_details', function (Blueprint $table) {
            // Add the new status column with updated enum values
            $table->enum('status', ['SCHEDULED', 'LIVE', 'COMPLETED', 'CANCELLED'])->default('SCHEDULED');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('match_details', function (Blueprint $table) {
            $table->dropColumn('status');
        });

        Schema::table('match_details', function (Blueprint $table) {
            $table->enum('status', ['ACTIVE', 'INACTIVE'])->default('ACTIVE');
        });
    }
};
