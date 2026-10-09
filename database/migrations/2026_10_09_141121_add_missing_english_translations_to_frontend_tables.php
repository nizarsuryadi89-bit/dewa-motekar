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
        Schema::table('settings', function (Blueprint $table) {
            $table->text('about_us_en')->nullable();
            $table->text('vision_en')->nullable();
            $table->text('mission_en')->nullable();
            $table->text('history_en')->nullable();
            $table->string('motto_en')->nullable();
            $table->text('announcement_en')->nullable();
        });
        Schema::table('programs', function (Blueprint $table) {
            $table->string('title_en')->nullable();
            $table->text('description_en')->nullable();
        });
        Schema::table('services', function (Blueprint $table) {
            $table->string('name_en')->nullable();
            $table->text('description_en')->nullable();
        });
        Schema::table('staff', function (Blueprint $table) {
            $table->string('position_en')->nullable();
        });
        Schema::table('schedules', function (Blueprint $table) {
            $table->string('activity_en')->nullable();
            $table->string('location_en')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('schedules', function (Blueprint $table) {
            $table->dropColumn(['activity_en', 'location_en']);
        });
        Schema::table('staff', function (Blueprint $table) {
            $table->dropColumn('position_en');
        });
        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn(['name_en', 'description_en']);
        });
        Schema::table('programs', function (Blueprint $table) {
            $table->dropColumn(['title_en', 'description_en']);
        });
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn(['about_us_en', 'vision_en', 'mission_en', 'history_en', 'motto_en', 'announcement_en']);
        });
    }
};
