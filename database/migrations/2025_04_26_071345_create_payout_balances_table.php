<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payout_balances', function (Blueprint $table) {
            $table->unsignedBigInteger('organizer_id')->primary();
            $table->integer('payout_request_id');
            $table->decimal('total_earned', 10, 2)->default(0);
            $table->decimal('total_paid', 10, 2)->default(0);
            $table->decimal('current_balance', 10, 2)->default(0);
            $table->timestamps();

            // Optional foreign key to organizers table
            // $table->foreign('organizer_id')->references('id')->on('organizers')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payout_balances');
    }
};
