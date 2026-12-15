<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Coupon;
use App\Models\Maintenance;
use App\Models\Vehicle;
use App\Mail\BookingConfirmationMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;
use Illuminate\Validation\ValidationException;

class BookingController extends Controller
{
    /**
     * Store customer booking
     */
    public function store(Request $request)
    {


        /*
            |--------------------------------------------------------------------------
            | Validate Request
            |--------------------------------------------------------------------------
            */

        $validated = $request->validate([

            'vehicle_id' => 'required|exists:vehicles,id',

            'pickup_location' => 'required|string|max:255',

            'drop_location' => 'required|string|max:255',

            'pickup_date' => 'required|date',

            'drop_date' => 'required|date|after:pickup_date',

            'passengers' => 'required|integer|min:1',

            'coupon_code' => 'nullable|string|max:50',

        ]);

        $couponCode = strtoupper(trim((string) ($validated['coupon_code'] ?? '')));
        $couponCode = $couponCode === '' ? null : $couponCode;

        $booking = DB::transaction(function () use ($validated, $couponCode) {
            $vehicle = Vehicle::query()
                ->whereKey($validated['vehicle_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $overlappingBooking = Booking::query()
                ->where('vehicle_id', $vehicle->id)
                ->whereIn('status', ['pending', 'confirmed', 'active'])
                ->where('pickup_date', '<', $validated['drop_date'])
                ->where('drop_date', '>', $validated['pickup_date'])
                ->exists();

            $overlappingMaintenance = Maintenance::query()
                ->where('vehicle_id', $vehicle->id)
                ->whereIn('status', ['scheduled', 'in_progress'])
                ->whereDate('start_date', '<=', $validated['drop_date'])
                ->where(function ($dates) use ($validated): void {
                    $dates
                        ->whereNull('completion_date')
                        ->orWhereDate(
                            'completion_date',
                            '>=',
                            $validated['pickup_date']
                        );
                })
                ->exists();

            if ($overlappingBooking || $overlappingMaintenance) {
                return null;
            }

            $pickupDate = Carbon::parse($validated['pickup_date']);
            $dropDate = Carbon::parse($validated['drop_date']);
            $totalDays = max(1, $pickupDate->diffInDays($dropDate));
            $subtotal = round((float) $vehicle->price_per_day * $totalDays, 2);
            $discountAmount = 0.0;

            if ($couponCode !== null) {
                $coupon = Coupon::query()
                    ->where('code', $couponCode)
                    ->lockForUpdate()
                    ->first();

                if (!$coupon) {
                    throw ValidationException::withMessages([
                        'coupon_code' => 'The coupon code is invalid.',
                    ]);
                }

                $now = now();

                if (
                    !$coupon->is_active ||
                    ($coupon->starts_at && $coupon->starts_at->gt($now)) ||
                    ($coupon->expires_at && $coupon->expires_at->lt($now))
                ) {
                    throw ValidationException::withMessages([
                        'coupon_code' => 'This coupon is not currently active.',
                    ]);
                }

                if (
                    $coupon->usage_limit !== null &&
                    $coupon->used_count >= $coupon->usage_limit
                ) {
                    throw ValidationException::withMessages([
                        'coupon_code' => 'This coupon has reached its usage limit.',
                    ]);
                }

                if ($subtotal < (float) $coupon->min_amount) {
                    throw ValidationException::withMessages([
                        'coupon_code' => "The booking total does not meet this coupon's minimum amount.",
                    ]);
                }

                $discountAmount = $coupon->type === 'percent'
                    ? round($subtotal * (float) $coupon->value / 100, 2)
                    : min($subtotal, (float) $coupon->value);

                if ($coupon->max_discount !== null) {
                    $discountAmount = min(
                        $discountAmount,
                        (float) $coupon->max_discount
                    );
                }

                $discountAmount = min(round($discountAmount, 2), $subtotal);

                $coupon->increment('used_count');
            }

            $totalAmount = round($subtotal - $discountAmount, 2);
            $isFullyDiscounted = $totalAmount <= 0;

            $bookingData = [
                'booking_number' => 'BK-' . strtoupper(uniqid()),
                'user_id' => Auth::id(),
                'vehicle_id' => $vehicle->id,
                'pickup_location' => $validated['pickup_location'],
                'drop_location' => $validated['drop_location'],
                'pickup_date' => $validated['pickup_date'],
                'drop_date' => $validated['drop_date'],
                'price_per_day' => $vehicle->price_per_day,
                'total_days' => $totalDays,
                'total_amount' => $totalAmount,
                'discount_amount' => $discountAmount,
                'coupon_code' => $couponCode,
                'payment_status' => $isFullyDiscounted ? 'paid' : 'pending',
                'status' => $isFullyDiscounted ? 'confirmed' : 'pending',
                'notes' => 'Passengers: ' . $validated['passengers'],
            ];

            if ($isFullyDiscounted) {
                $bookingData['paid_at'] = now();
            }

            return Booking::query()->create($bookingData);
        });

        if ($booking === null) {
            return back()
                ->withInput()
                ->with(
                    'error',
                    'This vehicle is not available for the selected dates. Please choose different dates.'
                );
        }

        if ($booking->payment_status === 'paid') {
            $booking->load('customer');

            if ($booking->customer) {
                Mail::to($booking->customer->email)
                    ->queue(new BookingConfirmationMail($booking));
            }
        }


        /*
        |--------------------------------------------------------------------------
        | Redirect To Summary
        |--------------------------------------------------------------------------
        */

        return redirect()

            ->route(
                'booking.summary',
                $booking->id
            )

            ->with(
                'success',
                'Booking created successfully.'
            );
    }


    /**
     * Booking Summary
     */
    public function summary(Booking $booking)
    {
        /*
        |--------------------------------------------------------------------------
        | Security
        |--------------------------------------------------------------------------
        |
        | Customer can only see their own booking.
        |
        */

        if (
            $booking->user_id !== Auth::id()
        ) {

            abort(403);

        }


        /*
        |--------------------------------------------------------------------------
        | Load Vehicle
        |--------------------------------------------------------------------------
        */

        $booking->load('vehicle');


        return view(
            'booking.summary',
            compact('booking')
        );
    }


    /**
     * Rental History
     */
    public function history()
    {
        /*
        |--------------------------------------------------------------------------
        | Get Logged In Customer Bookings
        |--------------------------------------------------------------------------
        */

        $bookings = Booking::with('vehicle')

            ->where(
                'user_id',
                Auth::id()
            )

            ->latest()

            ->paginate(10);


        /*
        |--------------------------------------------------------------------------
        | Rental History View
        |--------------------------------------------------------------------------
        */

        return view(
            'booking.history',
            compact('bookings')
        );
    }

    public function cancel(Booking $booking)
    {
        if ($booking->user_id !== Auth::id()) {
            abort(403);
        }

        if (!in_array($booking->status, ['pending', 'confirmed'])) {
            return back()->with(
                'error',
                'This booking cannot be cancelled.'
            );
        }

        $booking->update([
            'status' => 'cancelled',
        ]);

        return redirect()
            ->route('rental.history')
            ->with(
                'success',
                'Booking cancelled successfully.'
            );
    }


    /**
     * Payment History
     */
    public function paymentHistory()
    {
        $payments = Booking::with('vehicle')
            ->where('user_id', Auth::id())
            ->whereIn('payment_status', [
                'paid',
                'refunded',
                'partially_refunded',
            ])
            ->latest('paid_at')
            ->paginate(10);

        return view(
            'payment.history',
            compact('payments')
        );
    }
}