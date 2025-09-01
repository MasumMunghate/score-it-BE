<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payout_transactions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('payout_request_id')->nullable();
            $table->unsignedBigInteger('organizer_id');
            $table->unsignedBigInteger('organizer_payout_details_id')->nullable();
            $table->decimal('amount', 10, 2);
            $table->string('transaction_id', 100);
            $table->string('method', 50);
            $table->enum('status', ['SUCCESS', 'FAILED']);
            $table->text('proof_url')->nullable();
            $table->text('note')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps(); // creates created_at and updated_at

            // Optional: Foreign key constraints
            // $table->foreign('payout_request_id')->references('id')->on('payout_requests')->onDelete('set null');
            // $table->foreign('organizer_id')->references('id')->on('organizers')->onDelete('cascade');
            // $table->foreign('organizer_payout_details_id')->references('id')->on('organizer_payout_details')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payout_transactions');
    }
};
