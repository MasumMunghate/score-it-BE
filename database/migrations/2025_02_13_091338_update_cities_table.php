<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up()
    {
        Schema::table('cities', function (Blueprint $table) {
            $table->dropColumn('state_name'); 
            $table->integer('state_id')->nullable()->after('id'); 
        });
    }
    public function down()
    {
        Schema::table('cities', function (Blueprint $table) {
            $table->string('state_name')->nullable(); 
            $table->dropColumn('state_id');
        });
    }
};