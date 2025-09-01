<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('teams', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->nullable();
            $table->string('contact_no')->nullable();
            $table->string('short_code', 10)->nullable();
            $table->string('logo')->nullable();
            $table->bigInteger('sport_id');
            $table->bigInteger('coach_id');
            $table->bigInteger('city_id')->nullable();
            $table->bigInteger('state_id');
            $table->bigInteger('country_id');
            $table->enum('status', ['ACTIVE', 'INACTIVE', 'PENDING'])->default('ACTIVE');
            $table->timestamps();

            
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('teams');
    }
};
