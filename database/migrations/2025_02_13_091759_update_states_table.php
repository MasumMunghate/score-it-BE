<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up()
    {
        Schema::table('states', function (Blueprint $table) {
            $table->dropColumn('country_name'); 
            $table->integer('country_id')->nullable()->after('id'); 
        });
    }
    public function down()
    {
        Schema::table('states', function (Blueprint $table) {
            $table->string('country_name')->nullable(); 
            $table->dropColumn('country_id');
        });
    }
};