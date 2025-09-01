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
        Schema::dropIfExists('organizers_event_rules');
        Schema::create('organizers_event_rules', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('event_id'); 
            $table->text('entry_type_id')->nullable(); 
            $table->text('rules');
            $table->text('more_rules_regulations')->nullable();
            $table->string('rules_document_url')->nullable();
            $table->enum('status', ['ACTIVE', 'INACTIVE'])->default('ACTIVE');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('organizers_event_rules');
    }
};
