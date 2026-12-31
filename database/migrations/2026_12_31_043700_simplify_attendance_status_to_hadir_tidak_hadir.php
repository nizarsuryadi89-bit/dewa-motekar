<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('attendance_details', function (Blueprint $table) {
            $table->string('status', 30)->default('Hadir')->change();
        });

        DB::table('attendance_details')
            ->whereIn('status', ['Sakit', 'Izin', 'Alpa'])
            ->update(['status' => 'Tidak Hadir']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Keep string status column to avoid data truncation on rollback.
    }
};
