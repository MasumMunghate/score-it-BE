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
        Schema::table('about_us', function (Blueprint $table) {
            $table->longText('content')->change();
        });
        Schema::table('security', function (Blueprint $table) {
            $table->longText('content')->change();
        });
        Schema::table('term_conditions', function (Blueprint $table) {
            $table->longText('term_conditions')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('about_us', function (Blueprint $table) {
            $table->string('content')->change();
        });
        Schema::table('security', function (Blueprint $table) {
            $table->string('content')->change();
        });
        Schema::table('term_conditions', function (Blueprint $table) {
            $table->string('term_conditions')->change();
        });
    }
};