<?php

namespace Tests\Feature;

use App\Models\Coupon;
use App\Mail\BookingConfirmationMail;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class CouponBookingTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::dropIfExists('coupons');
        Schema::dropIfExists('reviews');
        Schema::dropIfExists('maintenances');
        Schema::dropIfExists('bookings');
        Schema::dropIfExists('vehicles');
        Schema::dropIfExists('users');

        Schema::create('users', function (Blueprint $table): void {
            $table->id();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email')->unique();
            $table->string('phone')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('role')->default('customer');
            $table->timestamps();
        });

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
            $table->dateTime('paid_at')->nullable();
            $table->string('invoice_number')->nullable();
            $table->dateTime('invoice_generated_at')->nullable();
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

        Schema::create('coupons', function (Blueprint $table): void {
            $table->id();
            $table->string('code', 50)->unique();
            $table->string('type');
            $table->decimal('value', 10, 2);
            $table->decimal('min_amount', 10, 2)->default(0);
            $table->decimal('max_discount', 10, 2)->nullable();
            $table->unsignedInteger('usage_limit')->nullable();
            $table->unsignedInteger('used_count')->default(0);
            $table->dateTime('starts_at')->nullable();
            $table->dateTime('expires_at')->nullable();
            $table->boolean('is_active')->default(true);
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
    }

    public function test_percentage_coupon_is_applied_and_usage_counted_atomically(): void
    {
        $this->signIn();
        $vehicle = $this->createVehicle();
        $this->get(route('cars.show', $vehicle->id))
            ->assertOk()
            ->assertSee('name="coupon_code"', false);

        Coupon::query()->create([
            'code' => 'TENOFF',
            'type' => 'percent',
            'value' => 10,
            'min_amount' => 100,
            'max_discount' => 150,
            'usage_limit' => 1,
            'used_count' => 0,
            'is_active' => true,
        ]);

        $this->post(route('booking.store'), $this->bookingRequest($vehicle, ' tenoff '))
            ->assertRedirect(route('booking.summary', 1));

        $this->assertDatabaseHas('bookings', [
            'coupon_code' => 'TENOFF',
            'discount_amount' => 150,
            'total_amount' => 1850,
        ]);
        $this->assertDatabaseHas('coupons', [
            'code' => 'TENOFF',
            'used_count' => 1,
        ]);

        $this->get(route('booking.summary', 1))
            ->assertOk()
            ->assertSee('TENOFF')
            ->assertSee('-₹150.00')
            ->assertSee('₹1,850.00');

        \Illuminate\Support\Facades\DB::table('bookings')
            ->where('id', 1)
            ->update([
                'payment_status' => 'paid',
                'status' => 'confirmed',
            ]);

        $this->get(route('invoice.show', 1))
            ->assertOk()
            ->assertSee('TENOFF')
            ->assertSee('-₹150.00')
            ->assertSee('₹1,850.00');

        $this->get(route('admin.bookings.index'))
            ->assertOk()
            ->assertSee('TENOFF')
            ->assertSee('-₹150.00');

        $this->get(route('admin.bookings.show', 1))
            ->assertOk()
            ->assertSee('TENOFF')
            ->assertSee('-₹150.00')
            ->assertSee('₹1,850.00');
    }

    public function test_coupon_at_its_usage_limit_cannot_be_redeemed_again(): void
    {
        $this->signIn();
        $vehicle = $this->createVehicle();
        Coupon::query()->create([
            'code' => 'ONCE',
            'type' => 'fixed',
            'value' => 250,
            'min_amount' => 0,
            'usage_limit' => 1,
            'used_count' => 1,
            'is_active' => true,
        ]);

        $this->from('/cars/1')->post(
            route('booking.store'),
            $this->bookingRequest($vehicle, 'ONCE')
        )->assertRedirect('/cars/1')
            ->assertSessionHasErrors('coupon_code');

        $this->assertDatabaseCount('bookings', 0);
        $this->assertDatabaseHas('coupons', [
            'code' => 'ONCE',
            'used_count' => 1,
        ]);
    }

    public function test_fixed_coupon_discount_is_applied(): void
    {
        $this->signIn();
        $vehicle = $this->createVehicle();
        Coupon::query()->create([
            'code' => 'SAVE250',
            'type' => 'fixed',
            'value' => 250,
            'min_amount' => 0,
            'is_active' => true,
        ]);

        $this->post(
            route('booking.store'),
            $this->bookingRequest($vehicle, 'SAVE250')
        );

        $this->assertDatabaseHas('bookings', [
            'coupon_code' => 'SAVE250',
            'discount_amount' => 250,
            'total_amount' => 1750,
        ]);
    }

    public function test_fully_discounted_booking_is_confirmed_without_stripe_checkout(): void
    {
        Mail::fake();
        $this->signIn();
        $vehicle = $this->createVehicle();
        Coupon::query()->create([
            'code' => 'FREE',
            'type' => 'percent',
            'value' => 100,
            'min_amount' => 0,
            'is_active' => true,
        ]);

        $this->post(
            route('booking.store'),
            $this->bookingRequest($vehicle, 'FREE')
        )->assertRedirect(route('booking.summary', 1));

        $this->assertDatabaseHas('bookings', [
            'coupon_code' => 'FREE',
            'discount_amount' => 2000,
            'total_amount' => 0,
            'payment_status' => 'paid',
            'status' => 'confirmed',
        ]);
        Mail::assertQueued(BookingConfirmationMail::class);
    }

    private function createVehicle(): Vehicle
    {
        return Vehicle::query()->create([
            'vehicle_name' => 'Test vehicle',
            'brand' => 'Test Brand',
            'model' => 'Test model',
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

    private function signIn(): void
    {
        $user = new User();
        $user->forceFill([
            'id' => 1,
            'first_name' => 'Test',
            'last_name' => 'Customer',
            'email' => 'coupon-test@example.com',
            'password' => 'test-password',
            'role' => 'admin',
            'email_verified_at' => now(),
        ])->save();
        $this->actingAs($user);
    }

    private function bookingRequest(Vehicle $vehicle, string $couponCode): array
    {
        return [
            'vehicle_id' => $vehicle->id,
            'pickup_location' => 'Test pickup',
            'drop_location' => 'Test return',
            'pickup_date' => '2031-01-10',
            'drop_date' => '2031-01-12',
            'passengers' => 2,
            'coupon_code' => $couponCode,
        ];
    }
}
