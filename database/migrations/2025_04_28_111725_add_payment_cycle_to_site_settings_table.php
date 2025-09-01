<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        // First: drop the column if it exists
        if (Schema::hasColumn('site_settings', 'payment_cycle')) {
            Schema::table('site_settings', function (Blueprint $table) {
                $table->dropColumn('payment_cycle');
            });
        }

        // Then: add the column
        Schema::table('site_settings', function (Blueprint $table) {
            $table->enum('payment_cycle', ['monthly', 'yearly'])
                ->nullable()
                ->after('value');
        });
    }

    public function down()
    {
        Schema::table('site_settings', function (Blueprint $table) {
            if (Schema::hasColumn('site_settings', 'payment_cycle')) {
                $table->dropColumn('payment_cycle');
            }
        });
    }
};
