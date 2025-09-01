<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddBloodGroupToPlayerMetaTable extends Migration
{
    public function up()
    {
        Schema::table('player_meta', function (Blueprint $table) {
            $table->string('blood_group')->nullable()->after('height');
        });
    }

    public function down()
    {
        Schema::table('player_meta', function (Blueprint $table) {
            $table->dropColumn('blood_group');
        });
    }
}

