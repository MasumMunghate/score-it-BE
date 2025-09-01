<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeYoutubeLinkColumnTypeInMatchDetailsTable extends Migration
{
    public function up()
    {
        Schema::table('match_details', function (Blueprint $table) {
            $table->text('youtube_link')->nullable()->change();
        });
    }

    public function down()
    {
        Schema::table('match_details', function (Blueprint $table) {
            $table->string('youtube_link')->change();
        });
    }
}
;
