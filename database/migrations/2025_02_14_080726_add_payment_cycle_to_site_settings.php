<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->enum('payment_cycle', ['monthly', 'yearly'])->default('monthly')->after('value');
        });
    }

    public function down()
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->dropColumn('payment_cycle');
        });
    }
};

