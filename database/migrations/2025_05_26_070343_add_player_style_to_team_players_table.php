<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPlayerStyleToTeamPlayersTable extends Migration
{
    public function up()
    {
        Schema::table('team_players', function (Blueprint $table) {
            $table->string('player_style')->nullable()->after('jersey_number'); 
        });
    }

    public function down()
    {
        Schema::table('team_players', function (Blueprint $table) {
            $table->dropColumn('player_style');
        });
    }
}
