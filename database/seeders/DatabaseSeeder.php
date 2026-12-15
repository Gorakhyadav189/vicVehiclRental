<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Vehicle;
use App\Models\VehicleCategory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::query()->firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'first_name' => 'Admin',
                'last_name' => 'User',
                'phone' => '5550100001',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        if ($admin->role !== 'admin') {
            $admin->forceFill(['role' => 'admin'])->save();
        }

        $testUser = User::query()->firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'first_name' => 'Test',
                'last_name' => 'User',
                'phone' => '5550100002',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        if ($testUser->role !== 'user') {
            $testUser->forceFill(['role' => 'user'])->save();
        }

        VehicleCategory::query()->updateOrCreate(
            ['slug' => 'cars'],
            [
                'name' => 'Cars',
                'description' => 'Comfortable cars for city and highway travel.',
                'image' => null,
                'status' => true,
            ]
        );

        VehicleCategory::query()->updateOrCreate(
            ['slug' => 'bikes'],
            [
                'name' => 'Bikes',
                'description' => 'Two-wheelers for convenient local travel.',
                'image' => null,
                'status' => true,
            ]
        );

        $vehicles = [
            [
                'vehicle_number' => 'MH02AB1234',
                'vehicle_name' => 'Swift VXi',
                'brand' => 'Maruti Suzuki',
                'model' => 'Swift',
                'vehicle_type' => 'car',
                'fuel_type' => 'petrol',
                'transmission' => 'manual',
                'seats' => 5,
                'price_per_day' => 2200,
                'price_per_hour' => 250,
                'description' => 'Fuel-efficient hatchback with manual transmission.',
            ],
            [
                'vehicle_number' => 'MH01CD5678',
                'vehicle_name' => 'Creta SX',
                'brand' => 'Hyundai',
                'model' => 'Creta',
                'vehicle_type' => 'car',
                'fuel_type' => 'diesel',
                'transmission' => 'automatic',
                'seats' => 5,
                'price_per_day' => 4200,
                'price_per_hour' => 450,
                'description' => 'Spacious diesel SUV with automatic transmission.',
            ],
            [
                'vehicle_number' => 'KA03EF9012',
                'vehicle_name' => 'Nexon EV',
                'brand' => 'Tata',
                'model' => 'Nexon EV',
                'vehicle_type' => 'car',
                'fuel_type' => 'electric',
                'transmission' => 'automatic',
                'seats' => 5,
                'price_per_day' => 4800,
                'price_per_hour' => 500,
                'description' => 'Electric compact SUV suited to city and highway trips.',
            ],
            [
                'vehicle_number' => 'DL8CAF3456',
                'vehicle_name' => 'Ertiga VXi CNG',
                'brand' => 'Maruti Suzuki',
                'model' => 'Ertiga',
                'vehicle_type' => 'car',
                'fuel_type' => 'cng',
                'transmission' => 'manual',
                'seats' => 7,
                'price_per_day' => 3500,
                'price_per_hour' => 375,
                'description' => 'Seven-seat CNG MPV for family and group travel.',
            ],
            [
                'vehicle_number' => 'MH12GH7890',
                'vehicle_name' => 'Classic 350',
                'brand' => 'Royal Enfield',
                'model' => 'Classic 350',
                'vehicle_type' => 'bike',
                'fuel_type' => 'petrol',
                'transmission' => 'manual',
                'seats' => 2,
                'price_per_day' => 1100,
                'price_per_hour' => 125,
                'description' => 'Comfortable mid-size motorcycle for city and touring rides.',
            ],
            [
                'vehicle_number' => 'KA05JK2345',
                'vehicle_name' => 'Activa 6G',
                'brand' => 'Honda',
                'model' => 'Activa 6G',
                'vehicle_type' => 'bike',
                'fuel_type' => 'petrol',
                'transmission' => 'automatic',
                'seats' => 2,
                'price_per_day' => 550,
                'price_per_hour' => 70,
                'description' => 'Automatic scooter with practical storage for local travel.',
            ],
            [
                'vehicle_number' => 'TN09LM6789',
                'vehicle_name' => 'Apache RTR 160',
                'brand' => 'TVS',
                'model' => 'Apache RTR 160',
                'vehicle_type' => 'bike',
                'fuel_type' => 'petrol',
                'transmission' => 'manual',
                'seats' => 2,
                'price_per_day' => 750,
                'price_per_hour' => 90,
                'description' => 'Lightweight commuter motorcycle with responsive handling.',
            ],
            [
                'vehicle_number' => 'MH14NP0123',
                'vehicle_name' => '450X',
                'brand' => 'Ather',
                'model' => '450X',
                'vehicle_type' => 'bike',
                'fuel_type' => 'electric',
                'transmission' => 'automatic',
                'seats' => 2,
                'price_per_day' => 950,
                'price_per_hour' => 110,
                'description' => 'Electric scooter for quiet, low-emission city rides.',
            ],
        ];

        foreach ($vehicles as $vehicle) {
            Vehicle::query()->updateOrCreate(
                ['vehicle_number' => $vehicle['vehicle_number']],
                array_merge($vehicle, [
                    'status' => 'available',
                    'image' => null,
                ])
            );
        }
    }
}
