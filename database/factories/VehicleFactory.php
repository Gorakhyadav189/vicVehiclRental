<?php

namespace Database\Factories;

use App\Models\Vehicle;
use App\Models\VehicleCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Vehicle>
 */
class VehicleFactory extends Factory
{
    protected $model = Vehicle::class;

    public function definition(): array
    {
        $brands = ['Toyota', 'Honda', 'Hyundai', 'Ford', 'BMW', 'Mercedes-Benz', 'Audi', 'Tesla'];
        $brand = fake()->randomElement($brands);

        return [
            'category_id' => VehicleCategory::factory(),
            'vehicle_name' => $brand . ' ' . fake()->word(),
            'brand' => $brand,
            'model' => (string) fake()->year(),
            'vehicle_number' => strtoupper(fake()->bothify('??-##-??-####')),
            'vehicle_type' => 'car',
            'fuel_type' => fake()->randomElement(['petrol', 'diesel', 'electric', 'cng']),
            'transmission' => fake()->randomElement(['manual', 'automatic']),
            'seats' => fake()->randomElement([4, 5, 7]),
            'price_per_day' => fake()->numberBetween(1500, 8000),
            'price_per_hour' => fake()->numberBetween(100, 500),
            'status' => 'available',
            'description' => fake()->paragraph(),
        ];
    }
}
