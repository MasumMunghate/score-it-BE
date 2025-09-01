<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Drop UUID column if it already exists
        Schema::table('events', function (Blueprint $table) {
            if (Schema::hasColumn('events', 'uuid')) {
                $table->dropColumn('uuid');
            }
        });
        
        Schema::table('events', function (Blueprint $table) {
            $table->uuid('uuid')->nullable()->after('id'); // Add as nullable first
        });

        // Assign unique UUIDs to existing records
        DB::table('events')->get()->each(function ($event) {
            DB::table('events')
                ->where('id', $event->id)
                ->update(['uuid' => Str::uuid()]);
        });

        // Now enforce uniqueness and make it non-nullable
        Schema::table('events', function (Blueprint $table) {
            $table->unique('uuid');
            $table->uuid('uuid')->nullable(false)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            if (Schema::hasColumn('events', 'uuid')) {
                $table->dropUnique(['uuid']); // Drop unique constraint first
                $table->dropColumn('uuid'); // Then drop the column
            }
        });
    }
};