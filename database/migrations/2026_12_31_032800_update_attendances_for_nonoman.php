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
        Schema::table('attendances', function (Blueprint $table) {
            $table->string('class_name')->nullable()->after('division_id');
        });

        Schema::table('attendance_details', function (Blueprint $table) {
            $table->unsignedBigInteger('member_registration_id')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('attendance_details', function (Blueprint $table) {
            $table->unsignedBigInteger('member_registration_id')->nullable(false)->change();
        });

        Schema::table('attendances', function (Blueprint $table) {
            $table->dropColumn('class_name');
        });
    }
};
