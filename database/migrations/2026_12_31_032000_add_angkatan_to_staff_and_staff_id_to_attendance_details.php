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
        Schema::table('staff', function (Blueprint $table) {
            $table->string('angkatan', 100)->nullable()->after('class_name');
        });

        Schema::table('attendance_details', function (Blueprint $table) {
            $table->foreignId('staff_id')
                ->nullable()
                ->after('member_registration_id')
                ->constrained('staff')
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('attendance_details', function (Blueprint $table) {
            $table->dropConstrainedForeignId('staff_id');
        });

        Schema::table('staff', function (Blueprint $table) {
            $table->dropColumn('angkatan');
        });
    }
};
