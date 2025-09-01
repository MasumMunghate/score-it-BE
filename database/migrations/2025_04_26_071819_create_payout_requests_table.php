<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payout_requests', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('organizer_id');
            $table->unsignedBigInteger('organizer_payout_details_id');
            $table->decimal('requested_amount', 10, 2);
            $table->enum('status', ['PENDING', 'APPROVED', 'ON_HOLD', 'REJECTED', 'PAID'])->default('PENDING');
            $table->text('admin_remark')->nullable();
            $table->timestamp('requested_at')->nullable();
            $table->timestamps(); // This will create created_at and updated_at

            // Optional foreign keys if you want
            // $table->foreign('organizer_id')->references('id')->on('organizers')->onDelete('cascade');
            // $table->foreign('organizer_payout_details_id')->references('id')->on('organizer_payout_details')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payout_requests');
    }
};
