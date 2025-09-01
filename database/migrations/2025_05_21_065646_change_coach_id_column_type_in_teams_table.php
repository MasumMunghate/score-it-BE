<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeCoachIdColumnTypeInTeamsTable extends Migration
{
    public function up()
    {
        Schema::table('teams', function (Blueprint $table) {
            // Change column type to text
            $table->text('coach_id')->change();
        });
    }

    public function down()
    {
        Schema::table('teams', function (Blueprint $table) {
            // Revert back to bigInteger
            $table->bigInteger('coach_id')->change();
        });
    }
}
