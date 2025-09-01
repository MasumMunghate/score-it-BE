<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNotificationsTable extends Migration
{
    public function up(): void
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->bigInteger('sender_id')->nullable();
            $table->bigInteger('receiver_id')->nullable();
            $table->string('type');
            $table->bigInteger('reference_id')->nullable();

            $table->string('title');
            $table->text('message')->nullable();

            $table->boolean('is_read')->default(false);
            $table->string('redirect_url', 500)->nullable();

            $table->timestamps();

         
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
}

