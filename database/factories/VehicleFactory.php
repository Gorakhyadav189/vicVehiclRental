<?php

namespace Database\Factories;

use App\Models\Vehicle;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Vehicle>
 */
class VehicleFactory extends Factory
{
    protected $model = Vehicle::class;

    public function definition(): array
    {
        return [
            'vehicle_name' => fake()->words(2, true),
            'brand' => fake()->company(),
            'model' => fake()->bothify('Model-###'),
            'vehicle_number' => fake()->unique()->bothify('??##??####'),
            'vehicle_type' => fake()->randomElement(['car', 'bike']),
            'fuel_type' => fake()->randomElement([
                'petrol',
                'diesel',
                'electric',
                'cng',
            ]),
            'transmission' => fake()->randomElement(['manual', 'automatic']),
            'seats' => fake()->numberBetween(2, 7),
            'price_per_day' => fake()->numberBetween(500, 10000),
            'price_per_hour' => fake()->numberBetween(50, 1000),
            'status' => 'available',
            'description' => fake()->sentence(),
        ];
    }
}
