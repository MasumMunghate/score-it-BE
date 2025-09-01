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
        Schema::table('payout_transactions', function (Blueprint $table) {
            $table->enum('payment_status', ['PENDING', 'APPROVED','COMPLETED', 'ON_HOLD', 'REJECTED', 'PAID'])->default('PENDING')->after('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payout_transactions', function (Blueprint $table) {
            $table->dropColumn('payment_status');
        });
    }
};
