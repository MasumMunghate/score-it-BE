<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('organizer_entry_types', function (Blueprint $table) {
            $table->integer('organizer_id')->after('entry_type_id');
        });
        Schema::table('organizer_sub_entry_types', function (Blueprint $table) {
            $table->integer('organizer_id')->after('sub_entry_type_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('organizer_entry_types', function (Blueprint $table) {
            $table->dropColumn('organizer_id');
        });
        Schema::table('organizer_sub_entry_types', function (Blueprint $table) {
            $table->dropColumn('organizer_id');
        });
    }
};
