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
        $pickup = now()->addDays(fake()->numberBetween(1, 10));
        $drop = (clone $pickup)->addDays(fake()->numberBetween(1, 7));
        $days = $pickup->diffInDays($drop) ?: 1;
        $pricePerDay = 2500;

        return [
            'booking_number' => 'BK-' . strtoupper(uniqid()),
            'user_id' => User::factory(),
            'vehicle_id' => Vehicle::factory(),
            'pickup_location' => fake()->city(),
            'drop_location' => fake()->city(),
            'pickup_date' => $pickup->toDateString(),
            'drop_date' => $drop->toDateString(),
            'price_per_day' => $pricePerDay,
            'total_days' => $days,
            'total_amount' => $pricePerDay * $days,
            'payment_status' => 'pending',
            'status' => 'pending',
            'notes' => 'Passengers: 2',
        ];
    }
}
