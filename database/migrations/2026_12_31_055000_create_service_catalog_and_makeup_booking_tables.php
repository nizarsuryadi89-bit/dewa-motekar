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
        Schema::create('service_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('name_en')->nullable();
            $table->text('description')->nullable();
            $table->text('description_en')->nullable();
            $table->decimal('price', 12, 2)->nullable();
            $table->string('image')->nullable();
            $table->boolean('is_available')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('makeup_artists', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('specialty')->nullable();
            $table->string('specialty_en')->nullable();
            $table->text('bio')->nullable();
            $table->text('bio_en')->nullable();
            $table->decimal('price', 12, 2)->nullable();
            $table->string('whatsapp_number', 30)->nullable();
            $table->string('photo')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('makeup_bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('makeup_artist_id')->constrained()->cascadeOnDelete();
            $table->date('booking_date');
            $table->string('customer_name');
            $table->string('customer_phone', 30);
            $table->text('notes')->nullable();
            $table->enum('status', ['booked', 'completed', 'cancelled'])->default('booked');
            $table->timestamps();

            $table->index(['makeup_artist_id', 'booking_date', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('makeup_bookings');
        Schema::dropIfExists('makeup_artists');
        Schema::dropIfExists('service_items');
    }
};
