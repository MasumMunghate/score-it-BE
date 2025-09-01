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
        Schema::table('scorekeeper_meta', function (Blueprint $table) {
            $table->string('designation')->after('organizer_id');

            $table->dropColumn('designation_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('scorekeeper_meta', function (Blueprint $table) {
            $table->integer('designation_id')->after('organizer_id');

            $table->dropColumn('designation');
        });
    }
};
