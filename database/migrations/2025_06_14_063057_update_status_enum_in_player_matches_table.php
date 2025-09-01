<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class UpdateStatusEnumInPlayerMatchesTable extends Migration
{
    public function up()
    {
        DB::statement("ALTER TABLE player_matches MODIFY status ENUM('COMPLETED', 'CANCELLED', 'SCHEDULED', 'LIVE') DEFAULT 'SCHEDULED'");
    }

    public function down()
    {
        // Revert to original enum values
        DB::statement("ALTER TABLE player_matches MODIFY status ENUM('PENDING', 'IN_PROGRESS', 'COMPLETED', 'CANCELLED') DEFAULT 'PENDING'");
    }
}
