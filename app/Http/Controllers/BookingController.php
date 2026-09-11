<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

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

        $request->validate([

            'vehicle_id' => 'required|exists:vehicles,id',

            'pickup_location' => 'required|string|max:255',

            'drop_location' => 'required|string|max:255',

            'pickup_date' => 'required|date',

            'drop_date' => 'required|date|after_or_equal:pickup_date',

            'passengers' => 'required|integer|min:1',

        ]);


        /*
        |--------------------------------------------------------------------------
        | Get Vehicle
        |--------------------------------------------------------------------------
        */

        $vehicle = Vehicle::findOrFail(
            $request->vehicle_id
        );


        /*
        |--------------------------------------------------------------------------
        | Check Vehicle Availability
        |--------------------------------------------------------------------------
        |
        | Existing booking overlaps when:
        |
        | existing pickup < new drop
        | AND
        | existing drop > new pickup
        |
        */

        $overlappingBooking = Booking::where(
            'vehicle_id',
            $vehicle->id
        )

            ->whereIn('status', [
                'pending',
                'confirmed',
                'active'
            ])

            ->where(function ($query) use ($request) {

                $query->where(
                    'pickup_date',
                    '<',
                    $request->drop_date
                )

                    ->where(
                        'drop_date',
                        '>',
                        $request->pickup_date
                    );

            })

            ->first();


        /*
        |--------------------------------------------------------------------------
        | Vehicle Already Booked
        |--------------------------------------------------------------------------
        */

        if ($overlappingBooking) {

            return back()
                ->withInput()
                ->with(
                    'error',
                    'This vehicle is not available for the selected dates. Please choose different dates.'
                );

        }


        /*
        |--------------------------------------------------------------------------
        | Calculate Rental Days
        |--------------------------------------------------------------------------
        */

        $pickupDate = Carbon::parse(
            $request->pickup_date
        );

        $dropDate = Carbon::parse(
            $request->drop_date
        );


        $totalDays = $pickupDate->diffInDays(
            $dropDate
        );


        /*
        |--------------------------------------------------------------------------
        | Minimum 1 Day
        |--------------------------------------------------------------------------
        */

        if ($totalDays < 1) {

            $totalDays = 1;

        }


        /*
        |--------------------------------------------------------------------------
        | Calculate Total Amount
        |--------------------------------------------------------------------------
        */

        $totalAmount =
            $vehicle->price_per_day * $totalDays;


        /*
        |--------------------------------------------------------------------------
        | Create Booking
        |--------------------------------------------------------------------------
        */

        $booking = Booking::create([

            'booking_number' =>
                'BK-' . strtoupper(uniqid()),

            'user_id' =>
                Auth::id(),

            'vehicle_id' =>
                $vehicle->id,

            'pickup_location' =>
                $request->pickup_location,

            'drop_location' =>
                $request->drop_location,

            'pickup_date' =>
                $request->pickup_date,

            'drop_date' =>
                $request->drop_date,

            'price_per_day' =>
                $vehicle->price_per_day,

            'total_days' =>
                $totalDays,

            'total_amount' =>
                $totalAmount,

            'payment_status' =>
                'pending',

            'status' =>
                'pending',

            'notes' =>
                'Passengers: ' . $request->passengers,

        ]);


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