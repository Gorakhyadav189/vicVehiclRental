<?php

namespace Database\Factories;

use App\Models\Booking;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Booking>
 */
class BookingFactory extends Factory
{
    protected $model = Booking::class;

    public function definition(): array
    {
        $pickupDate = now()->addDays(30)->toDateString();
        $dropDate = now()->addDays(32)->toDateString();

        return [
            'booking_number' => 'BK-' . strtoupper(fake()->unique()->bothify('????######')),
            'user_id' => User::factory(),
            'vehicle_id' => Vehicle::factory(),
            'pickup_location' => fake()->address(),
            'drop_location' => fake()->address(),
            'pickup_date' => $pickupDate,
            'drop_date' => $dropDate,
            'price_per_day' => 1000,
            'total_days' => 2,
            'total_amount' => 2000,
            'payment_status' => 'pending',
            'status' => 'pending',
            'notes' => null,
        ];
    }

    public function paid(): static
    {
        return $this->state(fn (array $attributes): array => [
            'payment_status' => 'paid',
            'status' => 'confirmed',
            'paid_at' => now(),
        ]);
    }
}
