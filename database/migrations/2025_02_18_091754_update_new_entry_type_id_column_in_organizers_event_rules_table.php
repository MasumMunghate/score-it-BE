<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('organizers_event_rules', function (Blueprint $table) {
            $table->integer('entry_type_id')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('organizers_event_rules', function (Blueprint $table) {
            $table->dropColumn('entry_type_id');
        });

        Schema::table('organizers_event_rules', function (Blueprint $table) {
            $table->text('entry_type_id')->nullable();
        });
    }
};
