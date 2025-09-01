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
        Schema::table('users', function (Blueprint $table) {
            $table->uuid('uuid')->nullable()->after('id'); // Add as nullable first
        });

        // Assign unique UUIDs to existing records
        DB::table('users')->get()->each(function ($users) {
            DB::table('users')
                ->where('id', $users->id)
                ->update(['uuid' => Str::uuid()]);
        });

        // Now enforce uniqueness and make it non-nullable
        Schema::table('users', function (Blueprint $table) {
            $table->unique('uuid');
            $table->uuid('uuid')->nullable(false)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['uuid']); // Drop unique constraint first
            $table->dropColumn('uuid');
        });
    }
};
