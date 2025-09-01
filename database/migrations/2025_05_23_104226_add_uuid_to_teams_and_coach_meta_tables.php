<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration {
    public function up(): void
    {
        // Step 1: Add nullable uuid columns with index
        Schema::table('teams', function (Blueprint $table) {
            $table->string('uuid')->after('id')->nullable()->index();
        });

        Schema::table('coach_meta', function (Blueprint $table) {
            $table->string('uuid')->after('id')->nullable()->index();
        });

        // Step 2: Populate unique UUIDs where null (for 'teams')
        $this->populateUuids('teams');

        // Step 3: Populate unique UUIDs where null (for 'coach_meta')
        $this->populateUuids('coach_meta');
    }

    public function down(): void
    {
        Schema::table('teams', function (Blueprint $table) {
            $table->dropColumn('uuid');
        });

        Schema::table('coach_meta', function (Blueprint $table) {
            $table->dropColumn('uuid');
        });
    }

    private function populateUuids(string $tableName): void
    {
        $existingUuids = DB::table($tableName)->whereNotNull('uuid')->pluck('uuid')->toArray();

        DB::table($tableName)->whereNull('uuid')->orderBy('id')->chunkById(100, function ($records) use ($tableName, &$existingUuids) {
            foreach ($records as $record) {
                do {
                    $uuid = (string) Str::uuid();
                } while (in_array($uuid, $existingUuids));

                DB::table($tableName)
                    ->where('id', $record->id)
                    ->update(['uuid' => $uuid]);

                $existingUuids[] = $uuid;
            }
        });
    }
};
