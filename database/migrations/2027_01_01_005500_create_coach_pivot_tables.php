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
        Schema::create('employee_schedule', function (Blueprint $table) {
            $table->id();
            $table->foreignId('schedule_id')->constrained()->cascadeOnDelete();
            $table->foreignId('employee_id')->constrained('employees')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['schedule_id', 'employee_id']);
        });

        Schema::create('attendance_employee', function (Blueprint $table) {
            $table->id();
            $table->foreignId('attendance_id')->constrained()->cascadeOnDelete();
            $table->foreignId('employee_id')->constrained('employees')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['attendance_id', 'employee_id']);
        });

        // Copy existing single coach assignments into pivot tables
        if (Schema::hasColumn('schedules', 'employee_id')) {
            DB::table('schedules')
                ->whereNotNull('employee_id')
                ->get(['id', 'employee_id'])
                ->each(function ($row): void {
                    DB::table('employee_schedule')->insertOrIgnore([
                        'schedule_id' => $row->id,
                        'employee_id' => $row->employee_id,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                });
        }

        if (Schema::hasColumn('attendances', 'employee_id')) {
            DB::table('attendances')
                ->whereNotNull('employee_id')
                ->get(['id', 'employee_id'])
                ->each(function ($row): void {
                    DB::table('attendance_employee')->insertOrIgnore([
                        'attendance_id' => $row->id,
                        'employee_id' => $row->employee_id,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendance_employee');
        Schema::dropIfExists('employee_schedule');
    }
};
