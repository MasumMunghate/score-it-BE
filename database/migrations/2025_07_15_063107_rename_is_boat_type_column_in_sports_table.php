<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RenameIsBoatTypeColumnInSportsTable extends Migration
{
    public function up()
    {
        Schema::table('sports', function (Blueprint $table) {
            $table->renameColumn('is_boat_type', 'is_bout_type');
        });
    }

    public function down()
    {
        Schema::table('sports', function (Blueprint $table) {
            $table->renameColumn('is_bout_type', 'is_boat_type');
        });
    }
}
