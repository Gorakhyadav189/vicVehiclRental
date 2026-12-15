<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use App\Models\Booking;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('bookings:expire-pending', function () {
    $cutoff = now()->subMinutes(
        config('bookings.pending_expiration_minutes')
    );

    $cancelledCount = Booking::query()
        ->where('status', 'pending')
        ->where('payment_status', 'pending')
        ->where('created_at', '<', $cutoff)
        ->update(['status' => 'cancelled']);

    $this->info("Cancelled {$cancelledCount} expired pending booking(s).");
})->purpose('Cancel unpaid bookings that have expired');

Schedule::command('bookings:expire-pending')->everyFiveMinutes();
