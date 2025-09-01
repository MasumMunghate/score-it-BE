<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Step 1: Expand ENUM to include all values needed temporarily
        DB::statement("ALTER TABLE payments MODIFY payment_status ENUM(
            'PENDING', 
            'ACTIVE', 
            'COMPLETE', 
            'EXPIRY', 
            'EXPIRED', 
            'IN_PROGRESS', 
            'AUTHORIZED', 
            'CAPTURED', 
            'FAILED'
        )");

        // Step 2: Replace data
        DB::table('payments')->where('payment_status', 'ACTIVE')->update(['payment_status' => 'COMPLETE']);
        DB::table('payments')->where('payment_status', 'EXPIRY')->update(['payment_status' => 'EXPIRED']);

        // Step 3: Shrink ENUM by removing 'ACTIVE' and 'EXPIRY'
        DB::statement("ALTER TABLE payments MODIFY payment_status ENUM(
            'PENDING', 
            'COMPLETE', 
            'EXPIRED', 
            'IN_PROGRESS', 
            'AUTHORIZED', 
            'CAPTURED', 
            'FAILED'
        )");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Step 1: Add back 'ACTIVE' and 'EXPIRY'
        DB::statement("ALTER TABLE payments MODIFY payment_status ENUM(
            'PENDING', 
            'ACTIVE', 
            'COMPLETE', 
            'EXPIRY', 
            'EXPIRED', 
            'IN_PROGRESS', 
            'AUTHORIZED', 
            'CAPTURED', 
            'FAILED'
        )");

        // Step 2: Replace data back
        DB::table('payments')->where('payment_status', 'COMPLETE')->update(['payment_status' => 'ACTIVE']);
        DB::table('payments')->where('payment_status', 'EXPIRED')->update(['payment_status' => 'EXPIRY']);

        // Step 3: Shrink ENUM to remove 'COMPLETE' and 'EXPIRED'
        DB::statement("ALTER TABLE payments MODIFY payment_status ENUM(
            'PENDING', 
            'ACTIVE', 
            'EXPIRY', 
            'IN_PROGRESS', 
            'AUTHORIZED', 
            'CAPTURED', 
            'FAILED'
        )");
    }
};
