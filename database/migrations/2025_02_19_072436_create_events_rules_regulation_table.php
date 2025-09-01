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
        Schema::create('events_rules_regulation', function (Blueprint $table) {
            $table->id();
            $table->integer('event_id');
            $table->integer('sport_id')->nullable();
            $table->integer('entry_type_id')->nullable();
            $table->text('rules');
            $table->string('rules_document_url')->nullable();
            $table->enum('status', ['ACTIVE','INACTIVE'])->default('ACTIVE');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('events_rules_regulation');
    }
};
