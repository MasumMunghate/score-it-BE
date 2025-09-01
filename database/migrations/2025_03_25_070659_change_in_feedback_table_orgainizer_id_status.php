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
        Schema::table('feedback', function (Blueprint $table) {
            $table->integer('organizer_id')->nullable()->change();
            $table->enum('status', ['ACTIVE', 'INACTIVE'])->default('ACTIVE')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('feedback', function (Blueprint $table) {
            $table->integer('organizer_id')->nullable(false)->change();
            $table->enum('status', ['ACTIVE', 'INACTIVE'])->change();
        });
    }
};
