<?php



use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPaymentIdToTournamentRegistrationsTable extends Migration
{
    public function up()
    {
        Schema::table('tournament_registrations', function (Blueprint $table) {
            $table->string('payment_id')->nullable()->after('user_id');
        });
    }

    public function down()
    {
        Schema::table('tournament_registrations', function (Blueprint $table) {
            $table->dropColumn('payment_id');
        });
    }
}