<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMatchesTable extends Migration
{
    public function up()
    {
        Schema::create('matches', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('tournament_id');
            $table->bigInteger('round_id');
            $table->bigInteger('group_id')->nullable();

            $table->enum('match_type', ['INDIVIDUAL', 'TEAM']);

            // Team match fields
            $table->bigInteger('team1_id')->nullable();
            $table->bigInteger('team2_id')->nullable();

            // Individual match fields
            $table->bigInteger('player1_id')->nullable();
            $table->bigInteger('player2_id')->nullable();

            $table->bigInteger('winner_team_id')->nullable();
            $table->bigInteger('winner_player_id')->nullable();

            $table->enum('status', ['SCHEDULED', 'LIVE', 'COMPLETED', 'CANCELLED'])->default('SCHEDULED');
            $table->dateTime('scheduled_at');
            $table->dateTime('started_at')->nullable();
            $table->dateTime('ended_at')->nullable();

            $table->string('venue')->nullable();
            $table->bigInteger('referee_id')->nullable();
            $table->boolean('is_draw')->default(0);
            $table->text('notes')->nullable();
            $table->dateTime('start_date_time')->nullable();
            $table->dateTime('end_date_time')->nullable();

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('matches');
    }
}
