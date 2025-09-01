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
        Schema::dropIfExists('organizers');

        Schema::create('organizers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('organization_name');
            $table->text('sport_ids')->nullable();
            $table->text('organization_logo')->nullable();
            $table->string('address');
            $table->integer('designation_id');
            $table->enum('status', ['PENDING', 'IN_REVIEW', 'ON_HOLD', 'REJECT', 'ON_BOARD'])->default('PENDING');
            $table->text('reason')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('organizers');
    }
};
