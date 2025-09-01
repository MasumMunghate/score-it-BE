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
        Schema::table('organizer_payout_details', function (Blueprint $table) {
            $table->enum('status', ['ACTIVE', 'INACTIVE'])->default('Active')->after('is_verified');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('organizer_payout_details', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};
