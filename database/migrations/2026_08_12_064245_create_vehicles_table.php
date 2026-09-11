<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();

            $table->string('vehicle_name');
            $table->string('brand');
            $table->string('model');
            $table->string('vehicle_number')->unique();

            $table->enum('vehicle_type', ['car', 'bike']);

            $table->enum('fuel_type', [
                'petrol',
                'diesel',
                'electric',
                'cng'
            ]);

            $table->enum('transmission', [
                'manual',
                'automatic'
            ])->nullable();

            $table->integer('seats')->nullable();

            $table->decimal('price_per_day', 10, 2);
            $table->decimal('price_per_hour', 10, 2)->nullable();

            $table->enum('status', [
                'available',
                'rented',
                'maintenance',
                'unavailable'
            ])->default('available');

            $table->string('image')->nullable();

            $table->text('description')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
