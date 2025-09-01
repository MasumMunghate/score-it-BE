<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('matches', function (Blueprint $table) {
            if (!Schema::hasColumn('matches', 'uuid')) {
                $table->string('uuid')->nullable()->after('id');
            }
        });

        // Update existing rows with UUIDs where null
        DB::table('matches')
            ->whereNull('uuid')
            ->orWhere('uuid', '')
            ->update(['uuid' => DB::raw('UUID()')]);
    }

    public function down(): void
    {
        Schema::table('matches', function (Blueprint $table) {
            if (Schema::hasColumn('matches', 'uuid')) {
                $table->dropColumn('uuid');
            }
        });
    }
};