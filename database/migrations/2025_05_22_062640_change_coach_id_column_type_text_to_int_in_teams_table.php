<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class ChangeCoachIdColumnTypeTextToIntInTeamsTable extends Migration
{
    public function up()
    {
        // Step 1: Temporarily allow NULLs to clean invalid data
        Schema::table('teams', function (Blueprint $table) {
            $table->text('coach_id')->nullable()->change();
        });

        // Step 2: Update invalid coach_id values to NULL
        DB::table('teams')
            ->whereRaw("TRIM(coach_id) = '' OR coach_id REGEXP '[^0-9]'")
            ->update(['coach_id' => null]);

        // Step 3: Change column type to INTEGER
        Schema::table('teams', function (Blueprint $table) {
            $table->integer('coach_id')->nullable()->change(); // You can remove nullable if you want NOT NULL later
        });
    }

    public function down()
    {
        // Revert back to TEXT
        Schema::table('teams', function (Blueprint $table) {
            $table->text('coach_id')->nullable()->change();
        });
    }
}
