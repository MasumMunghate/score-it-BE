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
        Schema::table('match_details', function (Blueprint $table) {
              $table->dropColumn('scorekeeper_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('match_details', function (Blueprint $table) {
           $table->unsignedBigInteger('scorekeeper_id')->nullable();
        });
    }
};
