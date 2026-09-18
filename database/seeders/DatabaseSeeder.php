<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Vehicle;
use App\Models\VehicleCategory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Seed Admin User
        $admin = User::firstOrCreate(
            ['email' => 'admin@vicrentals.com'],
            [
                'first_name' => 'Super',
                'last_name' => 'Admin',
                'phone' => '9876543210',
                'role' => 'admin',
                'email_verified_at' => now(),
                'password' => Hash::make('Password123!'),
            ]
        );

        // 2. Seed Standard Customer
        $customer = User::firstOrCreate(
            ['email' => 'customer@vicrentals.com'],
            [
                'first_name' => 'John',
                'last_name' => 'Doe',
                'phone' => '9123456780',
                'role' => 'user',
                'email_verified_at' => now(),
                'password' => Hash::make('Password123!'),
            ]
        );

        // 3. Seed Vehicle Categories
        $categories = [
            [
                'name' => 'Sedan',
                'slug' => 'sedan',
                'description' => 'Comfortable and fuel-efficient cars ideal for business and city drives.',
                'status' => true,
            ],
            [
                'name' => 'SUV',
                'slug' => 'suv',
                'description' => 'Spacious and powerful sport utility vehicles for family trips and rugged terrains.',
                'status' => true,
            ],
            [
                'name' => 'Luxury',
                'slug' => 'luxury',
                'description' => 'Premium vehicles delivering top-tier performance, prestige, and comfort.',
                'status' => true,
            ],
            [
                'name' => 'Bikes',
                'slug' => 'bikes',
                'description' => 'Agile motorcycles and scooters perfect for quick urban commutes.',
                'status' => true,
            ],
        ];

        $categoryModels = [];
        foreach ($categories as $catData) {
            $categoryModels[$catData['slug']] = VehicleCategory::firstOrCreate(
                ['slug' => $catData['slug']],
                $catData
            );
        }

        // 4. Seed Vehicles
        $sampleVehicles = [
            [
                'category_id' => $categoryModels['sedan']->id,
                'vehicle_name' => 'Honda Civic Elegance',
                'brand' => 'Honda',
                'model' => '2024',
                'vehicle_number' => 'DL-01-AB-1234',
                'vehicle_type' => 'car',
                'fuel_type' => 'petrol',
                'transmission' => 'automatic',
                'seats' => 5,
                'price_per_day' => 2500,
                'price_per_hour' => 200,
                'status' => 'available',
                'description' => 'Smooth ride, excellent fuel economy, and loaded with driver assist features.',
            ],
            [
                'category_id' => $categoryModels['suv']->id,
                'vehicle_name' => 'Toyota Fortuner 4x4',
                'brand' => 'Toyota',
                'model' => '2023',
                'vehicle_number' => 'HR-26-CD-5678',
                'vehicle_type' => 'car',
                'fuel_type' => 'diesel',
                'transmission' => 'automatic',
                'seats' => 7,
                'price_per_day' => 5500,
                'price_per_hour' => 450,
                'status' => 'available',
                'description' => 'Robust 7-seater SUV with all-wheel drive, premium leather seats, and high road presence.',
            ],
            [
                'category_id' => $categoryModels['luxury']->id,
                'vehicle_name' => 'Mercedes-Benz C-Class',
                'brand' => 'Mercedes-Benz',
                'model' => '2024',
                'vehicle_number' => 'MH-02-EF-9012',
                'vehicle_type' => 'car',
                'fuel_type' => 'petrol',
                'transmission' => 'automatic',
                'seats' => 5,
                'price_per_day' => 9000,
                'price_per_hour' => 800,
                'status' => 'available',
                'description' => 'Pure German luxury with ambient lighting, panoramic sunroof, and Burmester sound system.',
            ],
            [
                'category_id' => $categoryModels['bikes']->id,
                'vehicle_name' => 'Royal Enfield Himalayan',
                'brand' => 'Royal Enfield',
                'model' => '2024',
                'vehicle_number' => 'PB-65-GH-3456',
                'vehicle_type' => 'bike',
                'fuel_type' => 'petrol',
                'transmission' => 'manual',
                'seats' => 2,
                'price_per_day' => 1200,
                'price_per_hour' => 120,
                'status' => 'available',
                'description' => 'Adventure motorcycle built for exploration, mountain paths, and long journeys.',
            ],
        ];

        foreach ($sampleVehicles as $vData) {
            Vehicle::firstOrCreate(
                ['vehicle_number' => $vData['vehicle_number']],
                $vData
            );
        }
    }
}
