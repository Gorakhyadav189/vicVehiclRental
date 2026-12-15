<?php

namespace Tests\Feature;

use App\Mail\BookingConfirmationMail;
use App\Models\Booking;
use App\Models\Coupon;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\VehicleCategory;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class ProjectWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_sends_verification_and_verified_user_can_log_in(): void
    {
        Notification::fake();

        $this->post(route('register'), [
            'first_name' => 'Morgan',
            'last_name' => 'Driver',
            'email' => 'morgan@example.test',
            'phone' => '5551234567',
            'password' => 'SecurePassword123',
            'password_confirmation' => 'SecurePassword123',
        ])->assertRedirect(route('login'));

        $registeredUser = User::query()
            ->where('email', 'morgan@example.test')
            ->firstOrFail();

        $this->assertNull($registeredUser->email_verified_at);
        Notification::assertSentTo($registeredUser, VerifyEmail::class);

        $verifiedUser = User::factory()->create([
            'email' => 'verified@example.test',
            'password' => bcrypt('SecurePassword123'),
        ]);

        $this->post(route('login'), [
            'email' => $verifiedUser->email,
            'password' => 'SecurePassword123',
        ])->assertRedirect('/');

        $this->assertAuthenticatedAs($verifiedUser);
    }

    public function test_admin_middleware_blocks_a_normal_user(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get(route('admin.dashboard'))->assertForbidden();
    }

    public function test_customer_can_create_a_booking(): void
    {
        $user = User::factory()->create();
        VehicleCategory::factory()->create();
        $vehicle = Vehicle::factory()->create([
            'price_per_day' => 1250,
        ]);
        $this->actingAs($user);

        $this->post(route('booking.store'), $this->bookingPayload($vehicle))
            ->assertRedirect(route('booking.summary', 1));

        $this->assertDatabaseHas('bookings', [
            'user_id' => $user->id,
            'vehicle_id' => $vehicle->id,
            'status' => 'pending',
            'payment_status' => 'pending',
            'total_days' => 2,
            'total_amount' => 2500,
        ]);
    }

    public function test_overlapping_booking_is_rejected(): void
    {
        $user = User::factory()->create();
        $vehicle = Vehicle::factory()->create();
        Booking::factory()->create([
            'vehicle_id' => $vehicle->id,
            'pickup_date' => '2032-04-10',
            'drop_date' => '2032-04-12',
            'status' => 'pending',
        ]);
        $this->actingAs($user);

        $this->post(route('booking.store'), $this->bookingPayload($vehicle))
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertDatabaseCount('bookings', 1);
    }

    public function test_customer_can_cancel_their_own_booking(): void
    {
        $user = User::factory()->create();
        $booking = Booking::factory()->create([
            'user_id' => $user->id,
            'status' => 'pending',
        ]);
        $this->actingAs($user);

        $this->patch(route('booking.cancel', $booking))
            ->assertRedirect(route('rental.history'));

        $this->assertDatabaseHas('bookings', [
            'id' => $booking->id,
            'status' => 'cancelled',
        ]);
    }

    public function test_customer_cannot_access_another_users_booking_invoice_refund_or_profile(): void
    {
        $owner = User::factory()->create([
            'first_name' => 'Private',
            'last_name' => 'Owner',
        ]);
        $otherUser = User::factory()->create([
            'first_name' => 'Signed',
            'last_name' => 'In',
        ]);
        $booking = Booking::factory()
            ->paid()
            ->create(['user_id' => $owner->id]);
        $this->actingAs($otherUser);

        $this->get(route('booking.summary', $booking))->assertForbidden();
        $this->get(route('invoice.show', $booking))->assertForbidden();
        $this->patch(route('booking.cancel', $booking))->assertForbidden();
        $this->post(route('booking.refund', $booking))->assertForbidden();

        $this->get(route('profile', $owner->id))
            ->assertOk()
            ->assertViewHas(
                'user',
                fn (User $profile): bool => $profile->is($otherUser)
            )
            ->assertDontSee('Private Owner');
    }

    public function test_coupon_discount_is_applied_to_the_booking_total(): void
    {
        $user = User::factory()->create();
        $vehicle = Vehicle::factory()->create([
            'price_per_day' => 1200,
        ]);
        Coupon::query()->create([
            'code' => 'SAVE25',
            'type' => 'percent',
            'value' => 25,
            'min_amount' => 0,
            'max_discount' => 500,
            'is_active' => true,
        ]);
        $this->actingAs($user);

        $this->post(route('booking.store'), array_merge(
            $this->bookingPayload($vehicle),
            ['coupon_code' => 'save25']
        ))->assertRedirect(route('booking.summary', 1));

        $this->assertDatabaseHas('bookings', [
            'coupon_code' => 'SAVE25',
            'discount_amount' => 500,
            'total_amount' => 1900,
        ]);
    }

    public function test_signed_stripe_webhook_confirms_booking_and_queues_email(): void
    {
        config(['services.stripe.webhook_secret' => 'whsec_feature_test']);
        Mail::fake();

        $user = User::factory()->create();
        $booking = Booking::factory()->create([
            'user_id' => $user->id,
            'stripe_session_id' => 'cs_test_workflow',
        ]);
        $event = [
            'id' => 'evt_workflow',
            'type' => 'checkout.session.completed',
            'data' => [
                'object' => [
                    'id' => $booking->stripe_session_id,
                    'payment_status' => 'paid',
                    'payment_intent' => 'pi_test_workflow',
                ],
            ],
        ];
        $timestamp = time();
        $payload = json_encode($event, JSON_THROW_ON_ERROR);
        $signature = hash_hmac(
            'sha256',
            $timestamp . '.' . $payload,
            'whsec_feature_test'
        );

        $this->call(
            'POST',
            route('stripe.webhook'),
            [],
            [],
            [],
            [
                'CONTENT_TYPE' => 'application/json',
                'HTTP_STRIPE_SIGNATURE' => "t={$timestamp},v1={$signature}",
            ],
            $payload
        )->assertOk()
            ->assertJson(['received' => true]);

        $this->assertDatabaseHas('bookings', [
            'id' => $booking->id,
            'payment_status' => 'paid',
            'status' => 'confirmed',
            'stripe_payment_intent_id' => 'pi_test_workflow',
        ]);
        Mail::assertQueued(BookingConfirmationMail::class);
    }

    private function bookingPayload(Vehicle $vehicle): array
    {
        return [
            'vehicle_id' => $vehicle->id,
            'pickup_location' => 'Main station',
            'drop_location' => 'Main station',
            'pickup_date' => '2032-04-10',
            'drop_date' => '2032-04-12',
            'passengers' => 2,
        ];
    }
}
