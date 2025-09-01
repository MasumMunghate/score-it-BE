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
        Schema::table('event_sub_entry_types', function (Blueprint $table) {
            // Add entry_type_id foreign key column
            $table->integer('entry_type_id')->nullable()->after('sub_entry_type_id');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::table('event_sub_entry_types', function (Blueprint $table) {
            $table->dropColumn('entry_type_id');
        });
    }
};
