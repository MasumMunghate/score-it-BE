<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class UpdateStatusEnumInTournamentsTable extends Migration
{
    public function up()
    {
        // Rename existing 'IN_PROGRESS' to 'ONGOING' for data compatibility
        DB::statement("UPDATE tournaments SET status = 'ONGOING' WHERE status = 'IN_PROGRESS'");

        // Modify the ENUM values (Note: MySQL specific)
        DB::statement("ALTER TABLE tournaments MODIFY status ENUM('UPCOMING', 'ENROLLING', 'ONGOING', 'COMPLETED', 'CANCELLED') DEFAULT 'UPCOMING'");
    }

    public function down()
    {
        // Reverse the enum change
        DB::statement("UPDATE tournaments SET status = 'IN_PROGRESS' WHERE status = 'ONGOING'");
        DB::statement("ALTER TABLE tournaments MODIFY status ENUM('UPCOMING', 'ENROLLING', 'IN_PROGRESS', 'COMPLETED', 'CANCELLED') DEFAULT 'UPCOMING'");
    }
}
