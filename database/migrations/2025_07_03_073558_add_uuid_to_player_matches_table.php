<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class AddUuidToPlayerMatchesTable extends Migration
{
    public function up()
    {
        Schema::table('player_matches', function (Blueprint $table) {
            $table->uuid('uuid')->nullable()->after('id')->unique();
        });

        // Fill UUIDs for existing records
        \DB::table('player_matches')->whereNull('uuid')->get()->each(function ($record) {
            \DB::table('player_matches')
                ->where('id', $record->id)
                ->update(['uuid' => (string) Str::uuid()]);
        });
    }

    public function down()
    {
        Schema::table('player_matches', function (Blueprint $table) {
            $table->dropColumn('uuid');
        });
    }
}
