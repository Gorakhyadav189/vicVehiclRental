<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ExpirePendingBookingsTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::dropIfExists('bookings');
        Schema::create('bookings', function (Blueprint $table): void {
            $table->id();
            $table->string('status');
            $table->string('payment_status');
            $table->timestamps();
        });
    }

    public function test_it_cancels_only_pending_unpaid_bookings_older_than_configured_limit(): void
    {
        config(['bookings.pending_expiration_minutes' => 30]);

        $expiredBooking = $this->createBooking(
            'pending',
            'pending',
            now()->subMinutes(31)
        );
        $recentBooking = $this->createBooking(
            'pending',
            'pending',
            now()->subMinutes(29)
        );
        $confirmedBooking = $this->createBooking(
            'confirmed',
            'pending',
            now()->subMinutes(31)
        );
        $paidBooking = $this->createBooking(
            'pending',
            'paid',
            now()->subMinutes(31)
        );

        $this->artisan('bookings:expire-pending')
            ->expectsOutput('Cancelled 1 expired pending booking(s).')
            ->assertSuccessful();

        $this->assertSame(
            'cancelled',
            DB::table('bookings')->where('id', $expiredBooking)->value('status')
        );
        $this->assertSame(
            'pending',
            DB::table('bookings')->where('id', $recentBooking)->value('status')
        );
        $this->assertSame(
            'confirmed',
            DB::table('bookings')->where('id', $confirmedBooking)->value('status')
        );
        $this->assertSame(
            'pending',
            DB::table('bookings')->where('id', $paidBooking)->value('status')
        );
    }

    public function test_expiration_limit_is_configurable(): void
    {
        config(['bookings.pending_expiration_minutes' => 2]);

        $expiredBooking = $this->createBooking(
            'pending',
            'pending',
            now()->subMinutes(3)
        );
        $recentBooking = $this->createBooking(
            'pending',
            'pending',
            now()->subMinute()
        );

        $this->artisan('bookings:expire-pending')->assertSuccessful();

        $this->assertSame(
            'cancelled',
            DB::table('bookings')->where('id', $expiredBooking)->value('status')
        );
        $this->assertSame(
            'pending',
            DB::table('bookings')->where('id', $recentBooking)->value('status')
        );
    }

    private function createBooking(
        string $status,
        string $paymentStatus,
        $createdAt
    ): int {
        return DB::table('bookings')->insertGetId([
            'status' => $status,
            'payment_status' => $paymentStatus,
            'created_at' => $createdAt,
            'updated_at' => $createdAt,
        ]);
    }
}
