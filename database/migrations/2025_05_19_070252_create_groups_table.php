<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateGroupsTable extends Migration
{
    public function up()
    {
        Schema::create('groups', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('tournament_id');
            $table->string('name');
            $table->integer('order')->default(0);
            $table->timestamps();

        });
    }

    public function down()
    {
        Schema::dropIfExists('groups');
    }
}
