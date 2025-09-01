<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    
    public function up() {
        Schema::table('event_fee_combinations', function (Blueprint $table) {
            // Remove fees_structure column
            $table->dropColumn('fees_structure');

            // Add entry_type_id after discounts_offers column and make it nullable
            $table->integer('entry_type_id')->nullable()->after('discounts_offers');
        });
    }

    public function down() {
        Schema::table('event_fee_combinations', function (Blueprint $table) {
            // Add fees_structure column back if needed
            $table->text('fees_structure')->nullable();

            // Remove entry_type_id if rollback is needed
            $table->dropColumn('entry_type_id');
        });
    }
};
