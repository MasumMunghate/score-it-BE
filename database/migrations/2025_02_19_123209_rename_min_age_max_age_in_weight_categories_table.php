<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('weight_categories', function (Blueprint $table) {
            $table->renameColumn('min_age', 'min_weight');
            $table->renameColumn('max_age', 'max_weight');
        });
    }

    public function down()
    {
        Schema::table('weight_categories', function (Blueprint $table) {
            $table->renameColumn('min_weight', 'min_age');
            $table->renameColumn('max_weight', 'max_age');
        });
    }
};

