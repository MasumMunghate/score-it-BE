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
        Schema::table('player_meta', function (Blueprint $table) {
            $table->longText('address')->change();
        });
        Schema::table('player_meta', function (Blueprint $table) {
            $table->text('profile_img')->change()->nullable()->change();
        });
        Schema::table('player_meta', function (Blueprint $table) {
            $table->float('weight')->change();
        });
        Schema::table('player_meta', function (Blueprint $table) {
            $table->float('age')->change();
        });
        Schema::table('player_meta', function (Blueprint $table) {
            $table->enum('gender', ['MALE', 'FEMALE', 'OTHER'])->change();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('player_meta', function (Blueprint $table) {
            $table->string('address')->change();
        });
        Schema::table('player_meta', function (Blueprint $table) {
            $table->string('profile_img')->change();
        });
        Schema::table('player_meta', function (Blueprint $table) {
            $table->integer('weight')->change();
        });
        Schema::table('player_meta', function (Blueprint $table) {
            $table->integer('age')->change();
        });
        Schema::table('player_meta', function (Blueprint $table) {
            $table->enum('gender', ['male', 'female', 'other'])->change();
        });
    }
};
