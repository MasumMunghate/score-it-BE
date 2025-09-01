<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('event_gender_participation', function (Blueprint $table) {
            $table->integer('gender_participation_id')->change();
        });
        Schema::table('event_gender_participation', function (Blueprint $table) {
            $table->integer('event_id')->change();
        });
        Schema::table('entry_types', function (Blueprint $table) {
            $table->integer('sport_id')->change();
        });
        Schema::table('sub_entry_types', function (Blueprint $table) {
            $table->integer('sport_id')->change();
        });
        Schema::table('sub_entry_types', function (Blueprint $table) {
            $table->integer('entry_type_id')->change();
        });
        Schema::table('organizers', function (Blueprint $table) {
            $table->integer('user_id')->change();
        });
        Schema::table('organizers', function (Blueprint $table) {
            $table->string('organization_logo')->change();
        });
        Schema::table('site_settings', function (Blueprint $table) {
            $table->decimal('value', 10, 2)->change();
        });
        Schema::table('organizer_sports', function (Blueprint $table) {
            $table->integer('organizer_id')->change();
        });
        Schema::table('organizer_sports', function (Blueprint $table) {
            $table->integer('sport_id')->change();
        });
        Schema::table('organizer_entry_types', function (Blueprint $table) {
            $table->integer('organizer_sport_id')->change();
        });
        Schema::table('organizer_entry_types', function (Blueprint $table) {
            $table->integer('entry_type_id')->change();
        });
        Schema::table('organizer_sub_entry_types', function (Blueprint $table) {
            $table->integer('organizer_entry_type_id')->change();
        });
        Schema::table('organizer_sub_entry_types', function (Blueprint $table) {
            $table->integer('sub_entry_type_id')->change();
        });
        Schema::table('age_categories', function (Blueprint $table) {
            $table->integer('min_age')->change();
        });
        Schema::table('age_categories', function (Blueprint $table) {
            $table->integer('max_age')->change();
        });
        Schema::table('weight_categories', function (Blueprint $table) {
            $table->integer('min_age')->change();
        });
        Schema::table('weight_categories', function (Blueprint $table) {
            $table->integer('max_age')->change();
        });
        Schema::table('events', function (Blueprint $table) {
            $table->integer('organizer_id')->change();
        });
        Schema::table('events', function (Blueprint $table) {
            $table->string('start_date')->change();
        });
        Schema::table('events', function (Blueprint $table) {
            $table->string('end_date')->change();
        });
        Schema::table('events', function (Blueprint $table) {
            $table->longText('description')->change();
        });
        Schema::table('event_entry_type', function (Blueprint $table) {
            $table->integer('event_id')->change();
        });
        Schema::table('event_entry_type', function (Blueprint $table) {
            $table->integer('entry_type_id')->change();
        });
        Schema::table('event_sub_entry_types', function (Blueprint $table) {
            $table->integer('event_id')->change();
        });
        Schema::table('event_sub_entry_types', function (Blueprint $table) {
            $table->integer('sub_entry_type_id')->change();
        });
        Schema::table('event_weight_categories', function (Blueprint $table) {
            $table->integer('event_id')->change();
        });
        Schema::table('event_weight_categories', function (Blueprint $table) {
            $table->integer('weight_category_id')->change();
        });
        Schema::table('event_age_categories', function (Blueprint $table) {
            $table->integer('event_id')->change();
        });
        Schema::table('event_age_categories', function (Blueprint $table) {
            $table->integer('age_category_id')->change();
        });
        Schema::table('event_sport_types', function (Blueprint $table) {
            $table->integer('event_id')->change();
        });
        Schema::table('event_sport_types', function (Blueprint $table) {
            $table->integer('sport_type_id')->change();
        });
        Schema::table('event_formats', function (Blueprint $table) {
            $table->integer('event_id')->change();
        });
        Schema::table('event_formats', function (Blueprint $table) {
            $table->integer('event_format_id')->change();
        });
        Schema::table('organizers_event_rules', function (Blueprint $table) {
            $table->integer('event_id')->change();
        });
        // Schema::table('organizers_event_rules', function (Blueprint $table) {
        //     $table->integer('sport_id')->change();
        // });
        Schema::table('organizers_event_rules', function (Blueprint $table) {
            $table->integer('entry_type_id')->change();
        });
       
        Schema::table('event_fee_combinations', function (Blueprint $table) {
            $table->integer('age_variant_id')->change();
        });
        Schema::table('event_fee_combinations', function (Blueprint $table) {
            $table->integer('weight_variant_id')->change();
        });
       
        Schema::table('event_fees', function (Blueprint $table) {
            $table->integer('event_id')->change();
        });
        Schema::table('event_fees', function (Blueprint $table) {
            $table->integer('event_fee_combination_id')->change();
        });
        Schema::table('player_meta', function (Blueprint $table) {
            $table->integer('user_id')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('event_gender_participation', function (Blueprint $table) {
            $table->bigInteger('gender_participation_id')->change();
        });
        Schema::table('event_gender_participation', function (Blueprint $table) {
            $table->bigInteger('event_id')->change();
        });
        Schema::table('entry_types', function (Blueprint $table) {
            $table->bigInteger('sport_id')->change();
        });
        Schema::table('sub_entry_types', function (Blueprint $table) {
            $table->bigInteger('sport_id')->change();
        });
        Schema::table('sub_entry_types', function (Blueprint $table) {
            $table->bigInteger('entry_type_id')->change();
        });
        Schema::table('organizers', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->change();
        });
        Schema::table('organizers', function (Blueprint $table) {
            $table->text('organization_logo')->change();
        });
        Schema::table('site_settings', function (Blueprint $table) {
            $table->decimal('value', 8, 2)->change();
        });
        Schema::table('organizer_sports', function (Blueprint $table) {
            $table->bigInteger('organizer_id')->change();
        });
        Schema::table('organizer_sports', function (Blueprint $table) {
            $table->bigInteger('sport_id')->change();
        });
        Schema::table('organizer_entry_types', function (Blueprint $table) {
            $table->bigInteger('organizer_sport_id')->change();
        });
        Schema::table('organizer_entry_types', function (Blueprint $table) {
            $table->bigInteger('entry_type_id')->change();
        });
        Schema::table('organizer_sub_entry_types', function (Blueprint $table) {
            $table->bigInteger('organizer_entry_type_id')->change();
        });
        Schema::table('organizer_sub_entry_types', function (Blueprint $table) {
            $table->bigInteger('sub_entry_type_id')->change();
        });
        Schema::table('age_categories', function (Blueprint $table) {
            $table->Integer('min_age')->change();
        });
        Schema::table('age_categories', function (Blueprint $table) {
            $table->Integer('max_age')->change();
        });
        Schema::table('weight_categories', function (Blueprint $table) {
            $table->Integer('min_age')->change();
        });
        Schema::table('weight_categories', function (Blueprint $table) {
            $table->Integer('max_age')->change();
        });
        Schema::table('events', function (Blueprint $table) {
            $table->bigInteger('organizer_id')->change();
        });
        Schema::table('events', function (Blueprint $table) {
            $table->date('start_date')->change();
        });
        Schema::table('events', function (Blueprint $table) {
            $table->date('end_date')->change();
        });
        Schema::table('events', function (Blueprint $table) {
            $table->text('description')->change();
        });
        Schema::table('event_entry_type', function (Blueprint $table) {
            $table->bigInteger('event_id')->change();
        });
        Schema::table('event_entry_type', function (Blueprint $table) {
            $table->bigInteger('entry_type_id')->change();
        });
        Schema::table('event_sub_entry_types', function (Blueprint $table) {
            $table->bigInteger('event_id')->change();
        });
        Schema::table('event_sub_entry_types', function (Blueprint $table) {
            $table->bigInteger('sub_entry_type_id')->change();
        });
        Schema::table('event_weight_categories', function (Blueprint $table) {
            $table->bigInteger('event_id')->change();
        });
        Schema::table('event_weight_categories', function (Blueprint $table) {
            $table->bigInteger('weight_category_id')->change();
        });
        Schema::table('event_age_categories', function (Blueprint $table) {
            $table->bigInteger('event_id')->change();
        });
        Schema::table('event_age_categories', function (Blueprint $table) {
            $table->bigInteger('age_category_id')->change();
        });
        Schema::table('event_sport_types', function (Blueprint $table) {
            $table->bigInteger('event_id')->change();
        });
        Schema::table('event_sport_types', function (Blueprint $table) {
            $table->bigInteger('sport_type_id')->change();
        });
        Schema::table('event_formats', function (Blueprint $table) {
            $table->bigInteger('event_id')->change();
        });
        Schema::table('event_formats', function (Blueprint $table) {
            $table->bigInteger('event_format_id')->change();
        });
        Schema::table('organizers_event_rules', function (Blueprint $table) {
            $table->bigInteger('event_id')->change();
        });
        // Schema::table('organizers_event_rules', function (Blueprint $table) {
        //     $table->bigInteger('sport_id')->change();
        // });
        Schema::table('organizers_event_rules', function (Blueprint $table) {
            $table->bigInteger('entry_type_id')->change();
        });
        // Schema::table('event_fee_combinations', function (Blueprint $table) {
        //     $table->bigInteger('event_id')->change();
        // });
        Schema::table('event_fee_combinations', function (Blueprint $table) {
            $table->bigInteger('age_variant_id')->change();
        });
        Schema::table('event_fee_combinations', function (Blueprint $table) {
            $table->bigInteger('weight_variant_id')->change();
        });
      
        Schema::table('event_fees', function (Blueprint $table) {
            $table->bigInteger('event_id')->change();
        });
        Schema::table('event_fees', function (Blueprint $table) {
            $table->bigInteger('event_fee_combination_id')->change();
        });
        Schema::table('player_meta', function (Blueprint $table) {
            $table->bigInteger('user_id')->change();
        });
    }
};
