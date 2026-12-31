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
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->nullable();
            $table->string('phone', 30)->nullable();
            $table->enum('role_type', ['pelatih', 'karyawan', 'manajemen'])->default('karyawan');
            $table->string('position')->nullable();
            $table->string('position_en')->nullable();
            $table->foreignId('division_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->text('address')->nullable();
            $table->string('photo')->nullable();
            $table->boolean('is_active')->default(true);
            $table->date('joined_at')->nullable();
            $table->timestamps();
        });

        if (Schema::hasTable('staff')) {
            $nonNonoman = DB::table('staff')
                ->whereIn('category', ['manajemen', 'karyawan'])
                ->get();

            foreach ($nonNonoman as $row) {
                DB::table('employees')->insert([
                    'name' => $row->name,
                    'email' => $row->email ?? null,
                    'phone' => $row->phone ?? null,
                    'role_type' => $row->category,
                    'position' => $row->position,
                    'position_en' => $row->position_en ?? null,
                    'division_id' => $row->division_id ?? null,
                    'address' => $row->address ?? null,
                    'photo' => $row->photo,
                    'is_active' => true,
                    'created_at' => $row->created_at ?? now(),
                    'updated_at' => $row->updated_at ?? now(),
                ]);
            }

            DB::table('staff')
                ->whereIn('category', ['manajemen', 'karyawan'])
                ->delete();
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
