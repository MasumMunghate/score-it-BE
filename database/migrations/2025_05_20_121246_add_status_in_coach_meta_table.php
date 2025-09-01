<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasColumn('coach_meta', 'status')) {
            Schema::table('coach_meta', function (Blueprint $table) {
                $table->enum('status', ['ACTIVE', 'INACTIVE'])->after('country_id')->default('ACTIVE');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('coach_meta', 'status')) {
            Schema::table('coach_meta', function (Blueprint $table) {
                $table->dropColumn('status');
            });
        }
    }
};
