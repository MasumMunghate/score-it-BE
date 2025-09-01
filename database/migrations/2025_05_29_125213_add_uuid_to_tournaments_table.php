<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration {
    public function up(): void
    {
        // Step 1: Add nullable UUID column with index
        Schema::table('tournaments', function (Blueprint $table) {
            $table->string('uuid')->after('id')->nullable()->unique();
        });

        // Step 2: Populate UUIDs for existing rows
        DB::table('tournaments')->whereNull('uuid')->orderBy('id')->chunkById(100, function ($records) {
            foreach ($records as $record) {
                DB::table('tournaments')
                    ->where('id', $record->id)
                    ->update(['uuid' => (string) Str::uuid()]);
            }
        });
    }

    public function down(): void
    {
        Schema::table('tournaments', function (Blueprint $table) {
            $table->dropColumn('uuid');
        });
    }
};
