<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('organizer_payout_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('organizer_id');
            $table->enum('payout_method', ['BANK', 'UPI']);
            $table->string('account_holder_name', 100)->nullable();
            $table->string('bank_name', 100)->nullable();
            $table->string('account_number', 100)->nullable();
            $table->string('ifsc_code', 20)->nullable();
            $table->string('upi_id', 100)->nullable();
            $table->boolean('is_primary')->default(false);
            $table->boolean('is_verified')->default(false);
            $table->timestamps();

            // Optional: If you have an 'organizers' table
            // $table->foreign('organizer_id')->references('id')->on('organizers')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('organizer_payout_details');
    }
};
