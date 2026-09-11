<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {

            $table->id();

            $table->string('booking_number')->unique();

            // Customer
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Vehicle
            $table->foreignId('vehicle_id')
                ->constrained('vehicles')
                ->cascadeOnDelete();

            // Rental locations
            $table->string('pickup_location');

            $table->string('drop_location')->nullable();

            // Rental dates
            $table->date('pickup_date');

            $table->date('drop_date');

            // Pricing
            $table->decimal('price_per_day', 10, 2);

            $table->integer('total_days');

            $table->decimal('total_amount', 10, 2);

            // Payment
            $table->enum('payment_status', [
                'pending',
                'paid',
                'partial',
                'refunded'
            ])->default('pending');

            // Booking
            $table->enum('status', [
                'pending',
                'confirmed',
                'active',
                'completed',
                'cancelled'
            ])->default('pending');

            $table->text('notes')->nullable();

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};