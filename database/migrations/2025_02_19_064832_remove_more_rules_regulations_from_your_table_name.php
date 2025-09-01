<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('organizers_event_rules', function (Blueprint $table) {
            $table->dropColumn('more_rules_regulations');
        });
    }

    public function down(): void
    {
        Schema::table('organizers_event_rules', function (Blueprint $table) {
            $table->text('more_rules_regulations')->nullable();
        });
    }
};
