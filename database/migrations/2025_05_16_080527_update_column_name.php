<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// return new class extends Migration
// {
//     /**
//      * Run the migrations.
//      */
//     public function up(): void
//     {
//         Schema::table('coach_meta', function (Blueprint $table) {

//         });
//     }

//     /**
//      * Reverse the migrations.
//      */
//     public function down(): void
//     {
//         Schema::table('scorekeeper_meta', function (Blueprint $table) {

//         });
//     }
// };


return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('coach_meta', function (Blueprint $table) {
            $table->integer('state_id')->nullable()->change();
            $table->renameColumn('district_id', 'city_id')->nullable();
            $table->integer('country_id')->nullable()->after('city_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('coach_meta', function (Blueprint $table) {

            $table->dropColumn('country_id');
            $table->renameColumn('city_id', 'district_id');
        });
    }
};
