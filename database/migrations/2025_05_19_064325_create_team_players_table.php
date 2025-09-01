<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTeamPlayersTable extends Migration
{
    public function up()
    {
        Schema::create('team_players', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('user_id')->nullable();

            $table->bigInteger('team_id')->nullable();
            $table->bigInteger('coach_id')->nullable();
            $table->text('profile_img')->nullable();
            $table->integer('player_id')->nullable();
            $table->enum('gender', ['MALE', 'FEMALE', 'OTHER'])->nullable();
            $table->date('date_of_birth')->nullable();
            $table->decimal('weight',)->nullable();
            $table->decimal('height',)->nullable();
            $table->string('role',)->nullable();
            $table->integer('jersey_number')->nullable();
            $table->bigInteger('age_category_id')->nullable();
            $table->bigInteger('weight_category_id')->nullable();
            $table->string('preferred_position',)->nullable();
            $table->string('blood_group',)->nullable();
            $table->string('aadhar_number', 12)->nullable();
            $table->integer('country_id')->nullable();
            $table->integer('state_id')->nullable();
            $table->integer('city_id')->nullable();
            $table->bigInteger('player_type_id')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('team_players');
    }
}
