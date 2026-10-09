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
            $table->text('footer_description_en')->nullable()->after('footer_description');
        });

        Schema::table('hero_sliders', function (Blueprint $table) {
            $table->string('title_en')->nullable()->after('title');
            $table->text('subtitle_en')->nullable()->after('subtitle');
        });

        Schema::table('divisions', function (Blueprint $table) {
            $table->string('name_en')->nullable()->after('name');
            $table->text('description_en')->nullable()->after('description');
        });

        Schema::table('articles', function (Blueprint $table) {
            $table->string('title_en')->nullable()->after('title');
            $table->longText('content_en')->nullable()->after('content');
        });

        Schema::table('events', function (Blueprint $table) {
            $table->string('name_en')->nullable()->after('name');
            $table->text('description_en')->nullable()->after('description');
            $table->string('location_en')->nullable()->after('location');
        });

        Schema::table('achievements', function (Blueprint $table) {
            $table->string('title_en')->nullable()->after('title');
            $table->string('organizer_en')->nullable()->after('organizer');
            $table->text('description_en')->nullable()->after('description');
        });

        Schema::table('galleries', function (Blueprint $table) {
            $table->string('title_en')->nullable()->after('title');
            $table->text('description_en')->nullable()->after('description');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn(['footer_description_en']);
        });

        Schema::table('hero_sliders', function (Blueprint $table) {
            $table->dropColumn(['title_en', 'subtitle_en']);
        });

        Schema::table('divisions', function (Blueprint $table) {
            $table->dropColumn(['name_en', 'description_en']);
        });

        Schema::table('articles', function (Blueprint $table) {
            $table->dropColumn(['title_en', 'content_en']);
        });

        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn(['name_en', 'description_en', 'location_en']);
        });

        Schema::table('achievements', function (Blueprint $table) {
            $table->dropColumn(['title_en', 'organizer_en', 'description_en']);
        });

        Schema::table('galleries', function (Blueprint $table) {
            $table->dropColumn(['title_en', 'description_en']);
        });
    }
};
