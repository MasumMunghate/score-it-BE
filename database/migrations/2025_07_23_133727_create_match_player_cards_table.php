<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMatchPlayerCardsTable extends Migration
{
    public function up(): void
    {
        Schema::create('match_player_cards', function (Blueprint $table) {
            $table->id();
            $table->Integer('tournament_id');
            $table->Integer('match_id');
            $table->Integer('team_id');
            $table->Integer('tournament_team_player_id');
            $table->Integer('card_type_id');
            $table->Integer('assigned_by')->nullable(); // coach/admin user ID

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('match_player_cards');
    }
}
