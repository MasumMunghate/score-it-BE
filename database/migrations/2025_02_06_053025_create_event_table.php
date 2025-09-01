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
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('organizer_id'); 
            $table->string('event_name');
            $table->date('start_date');
            $table->date('end_date');
            $table->string('location');
            $table->text('description');
            $table->string('banner_url');
            $table->enum('status', ['DRAFT', 'PUBLISHED', 'EXPIRED', 'CANCELLED', 'COMPLETED'])->default('PUBLISHED');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
