<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class VehicleAvailabilityTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::dropIfExists('maintenances');
        Schema::dropIfExists('coupons');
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
            $table->string('booking_number')->unique();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('vehicle_id');
            $table->string('pickup_location');
            $table->string('drop_location')->nullable();
            $table->date('pickup_date');
            $table->date('drop_date');
            $table->decimal('price_per_day', 10, 2);
            $table->integer('total_days');
            $table->decimal('total_amount', 10, 2);
            $table->decimal('discount_amount', 10, 2)->default(0);
            $table->string('coupon_code', 50)->nullable();
            $table->string('payment_status')->default('pending');
            $table->string('status')->default('pending');
            $table->text('notes')->nullable();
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

    public function test_unavailable_dates_endpoint_returns_booking_and_maintenance_ranges(): void
    {
        $vehicle = $this->createVehicle();
        $this->createBooking(
            $vehicle,
            'pending',
            '2031-01-02',
            '2031-01-05'
        );
        $this->createBooking(
            $vehicle,
            'cancelled',
            '2031-01-06',
            '2031-01-09'
        );
        $this->createMaintenance(
            $vehicle,
            'scheduled',
            '2031-01-10',
            '2031-01-12'
        );
        $this->createMaintenance(
            $vehicle,
            'in_progress',
            '2031-01-15',
            null
        );

        $this->getJson(route('cars.unavailable-dates', $vehicle->id))
            ->assertOk()
            ->assertExactJson([
                'unavailable_ranges' => [
                    [
                        'from' => '2031-01-02',
                        'to' => '2031-01-04',
                        'kind' => 'booking',
                    ],
                    [
                        'from' => '2031-01-10',
                        'to' => '2031-01-12',
                        'kind' => 'maintenance',
                    ],
                    [
                        'from' => '2031-01-15',
                        'to' => null,
                        'kind' => 'maintenance',
                    ],
                ],
            ]);
    }

    public function test_booking_store_rejects_overlapping_bookings_and_maintenance(): void
    {
        $this->signIn();

        $bookedVehicle = $this->createVehicle('Booked vehicle');
        $this->createBooking(
            $bookedVehicle,
            'active',
            '2031-01-10',
            '2031-01-12'
        );

        $maintenanceVehicle = $this->createVehicle('Maintenance vehicle');
        $this->createMaintenance(
            $maintenanceVehicle,
            'in_progress',
            '2031-01-10',
            null
        );

        $this->post(route('booking.store'), $this->bookingRequest($bookedVehicle))
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->post(route('booking.store'), $this->bookingRequest($maintenanceVehicle))
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertDatabaseCount('bookings', 1);
    }

    public function test_booking_store_creates_booking_inside_available_window(): void
    {
        $this->signIn();
        $vehicle = $this->createVehicle();

        $response = $this->post(
            route('booking.store'),
            $this->bookingRequest($vehicle)
        );

        $response->assertRedirect(route('booking.summary', 1));
        $this->assertDatabaseHas('bookings', [
            'vehicle_id' => $vehicle->id,
            'status' => 'pending',
            'payment_status' => 'pending',
        ]);
        $this->assertTrue(
            DB::table('bookings')
                ->whereDate('pickup_date', '2031-01-10')
                ->whereDate('drop_date', '2031-01-12')
                ->exists()
        );
    }

    private function createVehicle(string $name = 'Test vehicle'): Vehicle
    {
        return Vehicle::query()->create([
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
        ]);
    }

    private function createBooking(
        Vehicle $vehicle,
        string $status,
        string $pickupDate,
        string $dropDate
    ): void {
        DB::table('bookings')->insert([
            'booking_number' => 'BK-' . uniqid(),
            'user_id' => 1,
            'vehicle_id' => $vehicle->id,
            'pickup_location' => 'Test pickup',
            'drop_location' => 'Test return',
            'pickup_date' => $pickupDate,
            'drop_date' => $dropDate,
            'price_per_day' => 1000,
            'total_days' => 2,
            'total_amount' => 2000,
            'payment_status' => 'pending',
            'status' => $status,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    private function createMaintenance(
        Vehicle $vehicle,
        string $status,
        string $startDate,
        ?string $completionDate
    ): void {
        DB::table('maintenances')->insert([
            'vehicle_id' => $vehicle->id,
            'status' => $status,
            'start_date' => $startDate,
            'completion_date' => $completionDate,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    private function signIn(): void
    {
        $user = new User();
        $user->forceFill([
            'id' => 1,
            'email_verified_at' => now(),
        ]);

        $this->actingAs($user);
    }

    private function bookingRequest(Vehicle $vehicle): array
    {
        return [
            'vehicle_id' => $vehicle->id,
            'pickup_location' => 'Test pickup',
            'drop_location' => 'Test return',
            'pickup_date' => '2031-01-10',
            'drop_date' => '2031-01-12',
            'passengers' => 2,
        ];
    }
}
