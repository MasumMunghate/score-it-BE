<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('player_meta', function (Blueprint $table) {
            $table->renameColumn('city', 'city_id');
            $table->renameColumn('state', 'state_id');
            $table->integer('country_id')->after('state_id')->nullable();
        });
    }

    public function down()
    {
        Schema::table('player_meta', function (Blueprint $table) {
            $table->renameColumn('city_id', 'city');
            $table->renameColumn('state_id', 'state');
            $table->dropColumn('country_id');
        });
    }
};

