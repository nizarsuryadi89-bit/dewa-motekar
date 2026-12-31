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
            $table->string('email')->nullable()->after('name');
            $table->string('phone', 30)->nullable()->after('email');
            $table->text('address')->nullable()->after('phone');
            $table->foreignId('division_id')->nullable()->after('address')->constrained()->nullOnDelete();
            $table->string('class_name')->nullable()->after('division_id');
            $table->string('school')->nullable()->after('class_name');
            $table->string('birth_place')->nullable()->after('school');
            $table->date('birth_date')->nullable()->after('birth_place');
            $table->text('reason')->nullable()->after('birth_date');
            $table->string('payment_proof')->nullable()->after('photo');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('staff', function (Blueprint $table) {
            $table->dropConstrainedForeignId('division_id');
            $table->dropColumn([
                'email',
                'phone',
                'address',
                'class_name',
                'school',
                'birth_place',
                'birth_date',
                'reason',
                'payment_proof',
            ]);
        });
    }
};
