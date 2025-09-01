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
        Schema::dropIfExists('event_fee_combinations');
        Schema::create('event_fee_combinations', function (Blueprint $table) {
            $table->id();
            $table->integer('event_id');
            $table->string('discounts_offers')->nullable();
            $table->string('fees_structure')->nullable();
            $table->integer('age_variant_id');
            $table->integer('weight_variant_id');
            $table->decimal('fee_amount', 10, 2);
            $table->enum('status', ['ACTIVE', 'INACTIVE'])->default('ACTIVE');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('event_fee_combinations');
    }
};
