<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up()
{
    Schema::table('team_players', function (Blueprint $table) {
        $table->unsignedBigInteger('gender_category_id')->after('weight_category_id')->nullable();
    });
}

public function down()
{
    Schema::table('team_players', function (Blueprint $table) {
        $table->dropColumn('gender_category_id');
    });
}

};
