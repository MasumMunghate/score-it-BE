<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('tournaments', function (Blueprint $table) {
            // First, rename the column
            $table->renameColumn('fixture_format', 'fixture_format_id');
        });

        Schema::table('tournaments', function (Blueprint $table) {
            // Then, change the data type (from enum to integer)
            $table->integer('fixture_format_id')->change();
        });
    }

    public function down()
    {
        Schema::table('tournaments', function (Blueprint $table) {
            // Revert data type to enum and rename back
            // Replace the enum values with actual ones you were using before
            $table->enum('fixture_format', ['value1', 'value2'])->change();
            $table->renameColumn('fixture_format_id', 'fixture_format');
        });
    }
};
