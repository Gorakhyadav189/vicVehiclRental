<?php

namespace Tests\Feature;

use App\Mail\BookingConfirmationMail;
use App\Models\Booking;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class StripeWebhookTest extends TestCase
{
    private const WEBHOOK_SECRET = 'whsec_test_secret';

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.stripe.webhook_secret' => self::WEBHOOK_SECRET,
        ]);

        Mail::fake();

        Schema::dropIfExists('bookings');
        Schema::dropIfExists('users');

        Schema::create('users', function (Blueprint $table): void {
            $table->id();
            $table->string('first_name')->nullable();
            $table->string('last_name')->nullable();
            $table->string('email');
            $table->timestamps();
        });

        Schema::create('bookings', function (Blueprint $table): void {
            $table->id();
            $table->string('booking_number');
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('vehicle_id');
            $table->decimal('total_amount', 10, 2)->default(0);
            $table->string('payment_status')->default('pending');
            $table->string('status')->default('pending');
            $table->string('stripe_session_id')->nullable();
            $table->string('stripe_payment_intent_id')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->string('stripe_refund_id')->nullable();
            $table->decimal('refund_amount', 10, 2)->nullable();
            $table->timestamp('refunded_at')->nullable();
            $table->timestamps();
        });
    }

    public function test_paid_checkout_webhook_confirms_booking_and_queues_email_once(): void
    {
        $booking = $this->createBooking();
        $event = $this->checkoutCompletedEvent($booking->stripe_session_id);

        $this->postSignedEvent($event)
            ->assertOk()
            ->assertJson(['received' => true]);

        $booking->refresh();

        $this->assertSame('paid', $booking->payment_status);
        $this->assertSame('confirmed', $booking->status);
        $this->assertSame('pi_test_123', $booking->stripe_payment_intent_id);
        $this->assertNotNull($booking->paid_at);
        Mail::assertQueued(BookingConfirmationMail::class);

        $this->postSignedEvent($event)->assertOk();

        Mail::assertQueuedCount(1);
    }

    public function test_charge_refunded_webhook_marks_booking_refunded(): void
    {
        $booking = $this->createBooking([
            'payment_status' => 'paid',
            'status' => 'confirmed',
            'stripe_payment_intent_id' => 'pi_test_123',
        ]);

        $event = [
            'id' => 'evt_refund_1',
            'type' => 'charge.refunded',
            'data' => [
                'object' => [
                    'payment_intent' => 'pi_test_123',
                    'amount_refunded' => 15000,
                    'refunds' => [
                        'data' => [
                            ['id' => 're_test_123'],
                        ],
                    ],
                ],
            ],
        ];

        $this->postSignedEvent($event)
            ->assertOk()
            ->assertJson(['received' => true]);

        $booking->refresh();

        $this->assertSame('refunded', $booking->payment_status);
        $this->assertSame('cancelled', $booking->status);
        $this->assertSame('re_test_123', $booking->stripe_refund_id);
        $this->assertSame('150.00', $booking->refund_amount);
        $this->assertNotNull($booking->refunded_at);
    }

    public function test_webhook_rejects_invalid_and_expired_signatures(): void
    {
        $event = [
            'id' => 'evt_invalid',
            'type' => 'unknown.event',
            'data' => ['object' => []],
        ];
        $payload = json_encode($event, JSON_THROW_ON_ERROR);

        $this->call(
            'POST',
            '/stripe/webhook',
            [],
            [],
            [],
            [
                'CONTENT_TYPE' => 'application/json',
                'HTTP_STRIPE_SIGNATURE' => 't=' . time() . ',v1=' . str_repeat('0', 64),
            ],
            $payload
        )->assertBadRequest();

        $this->postSignedEvent($event, time() - 301)
            ->assertBadRequest();
    }

    private function createBooking(array $attributes = []): Booking
    {
        $user = User::query()->create([
            'first_name' => 'Test',
            'last_name' => 'Customer',
            'email' => 'customer@example.test',
        ]);

        return Booking::query()->create(array_merge([
            'booking_number' => 'BOOK-TEST-1',
            'user_id' => $user->id,
            'vehicle_id' => 1,
            'total_amount' => 250.00,
            'stripe_session_id' => 'cs_test_123',
        ], $attributes));
    }

    private function checkoutCompletedEvent(string $sessionId): array
    {
        return [
            'id' => 'evt_checkout_1',
            'type' => 'checkout.session.completed',
            'data' => [
                'object' => [
                    'id' => $sessionId,
                    'payment_status' => 'paid',
                    'payment_intent' => 'pi_test_123',
                ],
            ],
        ];
    }

    private function postSignedEvent(
        array $event,
        ?int $timestamp = null
    ): TestResponse {
        $timestamp = $timestamp ?? time();
        $payload = json_encode($event, JSON_THROW_ON_ERROR);
        $signature = hash_hmac(
            'sha256',
            $timestamp . '.' . $payload,
            self::WEBHOOK_SECRET
        );

        return $this->call(
            'POST',
            '/stripe/webhook',
            [],
            [],
            [],
            [
                'CONTENT_TYPE' => 'application/json',
                'HTTP_STRIPE_SIGNATURE' => "t={$timestamp},v1={$signature}",
            ],
            $payload
        );
    }
}
