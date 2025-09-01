<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class MakeCityIdNullableInCoachMetaTable extends Migration
{
    public function up()
    {
        Schema::table('coach_meta', function (Blueprint $table) {
            $table->integer('city_id')->nullable()->change();
        });
    }

    public function down()
    {
        Schema::table('coach_meta', function (Blueprint $table) {
            $table->integer('city_id')->nullable(false)->change();
        });
    }
}
