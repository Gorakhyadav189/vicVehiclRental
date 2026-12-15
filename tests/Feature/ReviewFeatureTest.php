<?php

namespace Tests\Feature;

use App\Models\Review;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ReviewFeatureTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::dropIfExists('reviews');
        Schema::dropIfExists('bookings');
        Schema::dropIfExists('vehicles');
        Schema::dropIfExists('users');

        Schema::create('users', function (Blueprint $table): void {
            $table->id();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email')->unique();
            $table->string('phone')->nullable();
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
            $table->string('status');
            $table->date('pickup_date')->nullable();
            $table->date('drop_date')->nullable();
            $table->timestamps();
        });

        Schema::create('reviews', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('vehicle_id');
            $table->unsignedBigInteger('booking_id')->unique();
            $table->unsignedTinyInteger('rating');
            $table->text('comment')->nullable();
            $table->string('status')->default('pending');
            $table->timestamps();
        });
    }

    public function test_only_owner_of_completed_booking_can_review_once(): void
    {
        $user = $this->createUser();
        $this->actingAs($user);
        $vehicle = $this->createVehicle();
        $booking = $this->createBooking($user, $vehicle, 'completed');

        $this->get(route('cars.show', $vehicle))
            ->assertOk()
            ->assertSee('Write a review')
            ->assertSee($booking->booking_number);

        $payload = [
            'booking_id' => $booking->id,
            'rating' => 5,
            'comment' => 'Excellent vehicle.',
        ];

        $this->post(route('reviews.store', $vehicle), $payload)
            ->assertRedirect()
            ->assertSessionHas('review_success');

        $this->assertDatabaseHas('reviews', [
            'booking_id' => $booking->id,
            'user_id' => $user->id,
            'vehicle_id' => $vehicle->id,
            'rating' => 5,
            'status' => 'pending',
        ]);

        $this->post(route('reviews.store', $vehicle), $payload)
            ->assertSessionHasErrors('booking_id');
        $this->assertDatabaseCount('reviews', 1);

        $otherUser = $this->createUser('other@example.com');
        $otherBooking = $this->createBooking($otherUser, $vehicle, 'completed');
        $this->post(route('reviews.store', $vehicle), [
            'booking_id' => $otherBooking->id,
            'rating' => 4,
        ])->assertForbidden();

        $unfinishedBooking = $this->createBooking($user, $vehicle, 'active');
        $this->post(route('reviews.store', $vehicle), [
            'booking_id' => $unfinishedBooking->id,
            'rating' => 4,
        ])->assertForbidden();
    }

    public function test_only_approved_reviews_are_public_and_counted(): void
    {
        $user = $this->createUser();
        $vehicle = $this->createVehicle();
        $approvedBooking = $this->createBooking($user, $vehicle, 'completed');
        $pendingBooking = $this->createBooking($user, $vehicle, 'completed');

        $this->createReview($user, $vehicle, $approvedBooking, 5, 'Visible review', 'approved');
        $this->createReview($user, $vehicle, $pendingBooking, 1, 'Hidden review', 'pending');

        $this->get(route('cars.show', $vehicle))
            ->assertOk()
            ->assertSee('Visible review')
            ->assertDontSee('Hidden review')
            ->assertSee('5.0');

        $this->get(route('cars.index'))
            ->assertOk()
            ->assertSee('vehicle-rating')
            ->assertSee('(1 review)', false);
    }

    public function test_admin_can_approve_and_delete_reviews(): void
    {
        $admin = $this->createUser('admin@example.com', 'admin');
        $this->actingAs($admin);
        $vehicle = $this->createVehicle();
        $booking = $this->createBooking($admin, $vehicle, 'completed');
        $review = $this->createReview($admin, $vehicle, $booking, 4, 'Moderate me', 'pending');

        $this->get(route('admin.reviews.index'))
            ->assertOk()
            ->assertSee('Moderate me');

        $this->patch(route('admin.reviews.approve', $review))
            ->assertRedirect(route('admin.reviews.index'));
        $this->assertDatabaseHas('reviews', [
            'id' => $review->id,
            'status' => 'approved',
        ]);

        $this->delete(route('admin.reviews.destroy', $review))
            ->assertRedirect(route('admin.reviews.index'));
        $this->assertDatabaseMissing('reviews', ['id' => $review->id]);
    }

    public function test_rating_must_be_between_one_and_five(): void
    {
        $user = $this->createUser();
        $this->actingAs($user);
        $vehicle = $this->createVehicle();
        $booking = $this->createBooking($user, $vehicle, 'completed');

        $this->post(route('reviews.store', $vehicle), [
            'booking_id' => $booking->id,
            'rating' => 6,
        ])->assertSessionHasErrors('rating');

        $this->assertDatabaseCount('reviews', 0);
    }

    private function createUser(
        string $email = 'reviewer@example.com',
        string $role = 'customer'
    ): User {
        $user = new User();
        $user->forceFill([
            'first_name' => 'Review',
            'last_name' => 'Tester',
            'email' => $email,
            'password' => 'password',
            'role' => $role,
        ])->save();

        return $user;
    }

    private function createVehicle(): Vehicle
    {
        return Vehicle::query()->create([
            'vehicle_name' => 'Review vehicle',
            'brand' => 'Test Brand',
            'model' => 'Test model',
            'vehicle_number' => 'REV-' . uniqid(),
            'vehicle_type' => 'car',
            'fuel_type' => 'petrol',
            'transmission' => 'manual',
            'seats' => 5,
            'price_per_day' => 1000,
            'status' => 'available',
        ]);
    }

    private function createBooking(
        User $user,
        Vehicle $vehicle,
        string $status
    ): object {
        $id = DB::table('bookings')->insertGetId([
            'booking_number' => 'BK-' . uniqid(),
            'user_id' => $user->id,
            'vehicle_id' => $vehicle->id,
            'status' => $status,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return DB::table('bookings')->find($id);
    }

    private function createReview(
        User $user,
        Vehicle $vehicle,
        object $booking,
        int $rating,
        string $comment,
        string $status
    ): Review {
        return Review::query()->create([
            'user_id' => $user->id,
            'vehicle_id' => $vehicle->id,
            'booking_id' => $booking->id,
            'rating' => $rating,
            'comment' => $comment,
            'status' => $status,
        ]);
    }
}
