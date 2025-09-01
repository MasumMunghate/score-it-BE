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
        Schema::create('player_meta', function (Blueprint $table) {
            $table->id(); 
            $table->bigInteger('user_id'); 
            $table->string('coach_name');
            $table->enum('gender', ['male', 'female', 'other']);
            $table->string('address');
            $table->string('city');
            $table->string('state');
            $table->string('district');
            $table->integer('zip_code');
            $table->integer('age');
            $table->integer('weight');
            $table->string('date_of_birth'); 
            $table->string('profile_img');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('player_meta');
    }
};
