<?php

namespace Tests\Feature;

use App\Models\Vehicle;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class CarsSearchTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::dropIfExists('reviews');
        Schema::dropIfExists('maintenances');
        Schema::dropIfExists('bookings');
        Schema::dropIfExists('vehicles');

        Schema::create('vehicles', function (Blueprint $table): void {
            $table->id();
            $table->string('vehicle_name');
            $table->string('brand');
            $table->string('model');
            $table->string('vehicle_number')->unique();
            $table->string('vehicle_type');
            $table->string('fuel_type');
            $table->string('transmission')->nullable();
            $table->integer('seats')->nullable();
            $table->decimal('price_per_day', 10, 2);
            $table->decimal('price_per_hour', 10, 2)->nullable();
            $table->string('status')->default('available');
            $table->string('image')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('bookings', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('vehicle_id');
            $table->string('status');
            $table->date('pickup_date');
            $table->date('drop_date');
            $table->timestamps();
        });

        Schema::create('reviews', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('vehicle_id');
            $table->unsignedBigInteger('booking_id')->unique();
            $table->unsignedTinyInteger('rating');
            $table->text('comment')->nullable();
            $table->string('status');
            $table->timestamps();
        });

        Schema::create('maintenances', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('vehicle_id');
            $table->string('status');
            $table->date('start_date');
            $table->date('completion_date')->nullable();
            $table->timestamps();
        });
    }

    public function test_search_and_vehicle_filters_are_applied(): void
    {
        $matchingVehicle = $this->createVehicle('Kona', [
            'brand' => 'Hyundai',
            'model' => 'Kona',
            'vehicle_type' => 'car',
            'fuel_type' => 'diesel',
            'transmission' => 'automatic',
            'seats' => 5,
            'price_per_day' => 3500,
        ]);

        $this->createVehicle('Creta', [
            'brand' => 'Hyundai',
            'model' => 'Creta',
            'vehicle_type' => 'car',
            'fuel_type' => 'diesel',
            'transmission' => 'automatic',
            'seats' => 5,
            'price_per_day' => 4500,
        ]);

        $this->createVehicle('Hyundai Scooter', [
            'brand' => 'Hyundai',
            'model' => 'Scooter',
            'vehicle_type' => 'bike',
            'fuel_type' => 'diesel',
            'transmission' => 'automatic',
            'seats' => 5,
            'price_per_day' => 3500,
        ]);

        $response = $this->get(route('cars.index', [
            'keyword' => 'hyundai',
            'vehicle_type' => 'car',
            'fuel_type' => 'diesel',
            'transmission' => 'automatic',
            'min_price' => 3000,
            'max_price' => 4000,
            'seats' => 5,
            'sort' => 'low_to_high',
        ]));

        $response->assertOk()
            ->assertViewHas('cars', function ($cars) use ($matchingVehicle): bool {
                return $cars->total() === 1 &&
                    $cars->first()->is($matchingVehicle);
            });
    }

    public function test_date_filter_excludes_overlapping_bookings_and_maintenance(): void
    {
        $pickupDate = '2030-04-10';
        $dropDate = '2030-04-12';

        $available = $this->createVehicle('Available Vehicle');

        $pendingBooking = $this->createVehicle('Pending Booking');
        $this->createBooking($pendingBooking->id, 'pending', '2030-04-11', '2030-04-13');

        $confirmedBooking = $this->createVehicle('Confirmed Booking');
        $this->createBooking($confirmedBooking->id, 'confirmed', '2030-04-09', '2030-04-11');

        $activeBooking = $this->createVehicle('Active Booking');
        $this->createBooking($activeBooking->id, 'active', '2030-04-10', '2030-04-12');

        $cancelledBooking = $this->createVehicle('Cancelled Booking');
        $this->createBooking($cancelledBooking->id, 'cancelled', '2030-04-11', '2030-04-13');

        $scheduledMaintenance = $this->createVehicle('Scheduled Maintenance');
        $this->createMaintenance(
            $scheduledMaintenance->id,
            'scheduled',
            '2030-04-11',
            '2030-04-12'
        );

        $ongoingMaintenance = $this->createVehicle('Ongoing Maintenance');
        $this->createMaintenance(
            $ongoingMaintenance->id,
            'in_progress',
            '2030-04-01',
            null
        );

        $completedMaintenance = $this->createVehicle('Completed Maintenance');
        $this->createMaintenance(
            $completedMaintenance->id,
            'completed',
            '2030-04-10',
            '2030-04-12'
        );

        $adjacentBooking = $this->createVehicle('Adjacent Booking');
        $this->createBooking($adjacentBooking->id, 'confirmed', '2030-04-08', $pickupDate);

        $response = $this->get(route('cars.index', [
            'pickup_date' => $pickupDate,
            'drop_date' => $dropDate,
        ]));

        $visibleNames = $response->assertOk()
            ->viewData('cars')
            ->getCollection()
            ->pluck('vehicle_name')
            ->all();

        $this->assertEqualsCanonicalizing([
            $available->vehicle_name,
            $cancelledBooking->vehicle_name,
            $completedMaintenance->vehicle_name,
            $adjacentBooking->vehicle_name,
        ], $visibleNames);
    }

    public function test_pagination_keeps_search_and_sort_query_parameters(): void
    {
        foreach (range(1, 10) as $number) {
            $this->createVehicle('Roadster ' . $number, [
                'price_per_day' => 500 + ($number * 100),
            ]);
        }

        $response = $this->get(route('cars.index', [
            'keyword' => 'Roadster',
            'sort' => 'low_to_high',
        ]));

        $response->assertOk()
            ->assertSee('Roadster 1')
            ->assertSee('keyword=Roadster', false)
            ->assertSee('sort=low_to_high', false)
            ->assertSee('page=2', false);

        $this->assertSame(9, $response->viewData('cars')->count());
        $this->assertSame(
            'Roadster 1',
            $response->viewData('cars')->first()->vehicle_name
        );
    }

    public function test_date_filter_requires_both_dates(): void
    {
        $this->get(route('cars.index', ['pickup_date' => '2030-04-10']))
            ->assertRedirect()
            ->assertSessionHasErrors('drop_date');
    }

    private function createVehicle(string $name, array $attributes = []): Vehicle
    {
        return Vehicle::query()->create(array_merge([
            'vehicle_name' => $name,
            'brand' => 'Test Brand',
            'model' => $name,
            'vehicle_number' => 'TEST-' . uniqid(),
            'vehicle_type' => 'car',
            'fuel_type' => 'petrol',
            'transmission' => 'manual',
            'seats' => 5,
            'price_per_day' => 1000,
            'price_per_hour' => 100,
            'status' => 'available',
        ], $attributes));
    }

    private function createBooking(
        int $vehicleId,
        string $status,
        string $pickupDate,
        string $dropDate
    ): void {
        DB::table('bookings')->insert([
            'vehicle_id' => $vehicleId,
            'status' => $status,
            'pickup_date' => $pickupDate,
            'drop_date' => $dropDate,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    private function createMaintenance(
        int $vehicleId,
        string $status,
        string $startDate,
        ?string $completionDate
    ): void {
        DB::table('maintenances')->insert([
            'vehicle_id' => $vehicleId,
            'status' => $status,
            'start_date' => $startDate,
            'completion_date' => $completionDate,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
