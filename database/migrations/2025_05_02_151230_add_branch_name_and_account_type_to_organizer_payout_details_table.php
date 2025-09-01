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
            $table->string('branch_name', 100)->nullable()->after('bank_name');
            $table->enum('account_type', ['SAVINGS', 'CURRENT'])->nullable()->after('branch_name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('organizer_payout_details', function (Blueprint $table) {
            Schema::table('organizer_payout_details', function (Blueprint $table) {
                $table->dropColumn(['branch_name', 'account_type']);
            });
        });
    }
};
