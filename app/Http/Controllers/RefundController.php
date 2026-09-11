<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Services\StripeService;
use Illuminate\Support\Facades\Auth;

class RefundController extends Controller
{
    /**
     * Refund booking
     */
    public function refund(
        Booking $booking,
        StripeService $stripe
    ) {

        /*
        |--------------------------------------------------------------------------
        | Security
        |--------------------------------------------------------------------------
        */

        if ($booking->user_id !== Auth::id()) {
            abort(403);
        }


        /*
        |--------------------------------------------------------------------------
        | Already Refunded
        |--------------------------------------------------------------------------
        */

        if ($booking->payment_status === 'refunded') {

            return back()->with(
                'error',
                'This booking has already been refunded.'
            );
        }


        /*
        |--------------------------------------------------------------------------
        | Payment Check
        |--------------------------------------------------------------------------
        */

        if ($booking->payment_status !== 'paid') {

            return back()->with(
                'error',
                'Only paid bookings can be refunded.'
            );
        }


        /*
        |--------------------------------------------------------------------------
        | Payment Intent Check
        |--------------------------------------------------------------------------
        */

        if (!$booking->stripe_payment_intent_id) {

            return back()->with(
                'error',
                'Stripe payment information is missing.'
            );
        }


        /*
        |--------------------------------------------------------------------------
        | Create Stripe Refund
        |--------------------------------------------------------------------------
        */

        try {

            $refund = $stripe->createRefund(
                $booking->stripe_payment_intent_id
            );

        } catch (\Exception $e) {

            return back()->with(
                'error',
                'Refund failed: ' . $e->getMessage()
            );
        }


        /*
        |--------------------------------------------------------------------------
        | Update Booking
        |--------------------------------------------------------------------------
        */

        $booking->update([

            'payment_status' => 'refunded',

            'status' => 'cancelled',

            'stripe_refund_id' =>
                $refund['id'] ?? null,

            'refund_amount' =>
                isset($refund['amount'])
                    ? $refund['amount'] / 100
                    : $booking->total_amount,

            'refunded_at' => now(),

        ]);


        /*
        |--------------------------------------------------------------------------
        | Success
        |--------------------------------------------------------------------------
        */

        return back()->with(
            'success',
            'Payment refunded successfully.'
        );
    }
}