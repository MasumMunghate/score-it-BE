<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsToPlayerMatchRoundsTable extends Migration
{
    public function up()
    {
        Schema::table('player_match_rounds', function (Blueprint $table) {
            $table->bigInteger('player_match_id')->after('id');
            $table->bigInteger('winner_id')->nullable()->after('player_match_id');
            $table->bigInteger('updated_by')->nullable()->after('winner_id');
        });
    }

    public function down()
    {
        Schema::table('player_match_rounds', function (Blueprint $table) {
            $table->dropColumn(['player_match_id', 'winner_id', 'updated_by']);
        });
    }
}
