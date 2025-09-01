<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddOtpContactNoStatusToUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('otp')->nullable()->after('password'); // Add 'otp' field
            $table->string('contact_no')->nullable()->after('otp'); // Add 'contact_no' field
            $table->enum('status', ['ACTIVE', 'INACTIVE', 'PENDING', 'BLOCK'])
                  ->default('ACTIVE')
                  ->after('contact_no'); // Add 'status' field
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['otp', 'contact_no', 'status']); // Drop the added fields
        });
    }
}
