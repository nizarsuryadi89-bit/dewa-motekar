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
        Schema::table('member_registrations', function (Blueprint $table) {
            $table->string('class_name')->nullable()->after('name');
            $table->string('birth_place')->nullable()->after('class_name');
            $table->date('birth_date')->nullable()->after('birth_place');
            $table->string('payment_proof')->nullable()->after('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('member_registrations', function (Blueprint $table) {
            $table->dropColumn(['class_name', 'birth_place', 'birth_date', 'payment_proof']);
        });
    }
};
