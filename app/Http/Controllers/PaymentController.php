<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Services\StripeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\BookingConfirmationMail;

class PaymentController extends Controller
{
    /**
     * Create Stripe Checkout Session
     */
    public function checkout(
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
        | Already Paid
        |--------------------------------------------------------------------------
        */

        if ($booking->payment_status === 'paid') {

            return redirect()
                ->route(
                    'booking.summary',
                    $booking->id
                )
                ->with(
                    'success',
                    'This booking has already been paid.'
                );
        }


        /*
        |--------------------------------------------------------------------------
        | Cancelled Booking
        |--------------------------------------------------------------------------
        */

        if ($booking->status === 'cancelled') {

            return redirect()
                ->route(
                    'booking.summary',
                    $booking->id
                )
                ->with(
                    'error',
                    'This booking has been cancelled.'
                );
        }


        /*
        |--------------------------------------------------------------------------
        | Load Vehicle
        |--------------------------------------------------------------------------
        */

        $booking->load('vehicle');


        /*
        |--------------------------------------------------------------------------
        | Create Stripe Session
        |--------------------------------------------------------------------------
        */

        $response =
            $stripe->createCheckoutSession(
                $booking
            );


        /*
        |--------------------------------------------------------------------------
        | Stripe Error
        |--------------------------------------------------------------------------
        */

        if (!isset($response['url'])) {

            return back()->with(
                'error',
                $response['error']['message']
                ?? 'Unable to create Stripe checkout session.'
            );
        }


        /*
        |--------------------------------------------------------------------------
        | Save Stripe Session ID
        |--------------------------------------------------------------------------
        */

        if (isset($response['id'])) {

            $booking->update([
                'stripe_session_id' =>
                    $response['id'],
            ]);
        }


        /*
        |--------------------------------------------------------------------------
        | Redirect to Stripe
        |--------------------------------------------------------------------------
        */

        return redirect()->away(
            $response['url']
        );
    }


    /**
     * Stripe Payment Success / Verification
     */
    public function success(
        Request $request,
        StripeService $stripe
    ) {

        /*
        |--------------------------------------------------------------------------
        | Get Session ID
        |--------------------------------------------------------------------------
        */

        $sessionId =
            $request->query('session_id');


        if (!$sessionId) {

            abort(
                400,
                'Stripe session ID missing.'
            );
        }


        /*
        |--------------------------------------------------------------------------
        | Retrieve Session from Stripe
        |--------------------------------------------------------------------------
        */

        $session =
            $stripe->retrieveCheckoutSession(
                $sessionId
            );


        /*
        |--------------------------------------------------------------------------
        | Verify Stripe Payment
        |--------------------------------------------------------------------------
        */

        if (
            !isset($session['payment_status']) ||
            $session['payment_status'] !== 'paid'
        ) {

            return redirect()
                ->route('payment.cancel')
                ->with(
                    'error',
                    'Payment could not be verified.'
                );
        }


        /*
        |--------------------------------------------------------------------------
        | Get Booking ID
        |--------------------------------------------------------------------------
        */

        $bookingId =
            $session['metadata']['booking_id']
            ?? null;


        if (!$bookingId) {

            abort(
                400,
                'Booking ID missing from Stripe session.'
            );
        }


        /*
        |--------------------------------------------------------------------------
        | Get Booking
        |--------------------------------------------------------------------------
        */

        $booking =
            Booking::with([
                'customer',
                'vehicle'
            ])->findOrFail($bookingId);


        /*
        |--------------------------------------------------------------------------
        | Security
        |--------------------------------------------------------------------------
        */

        if (
            $booking->user_id !==
            Auth::id()
        ) {
            abort(403);
        }


        /*
        |--------------------------------------------------------------------------
        | Prevent Duplicate Processing
        |--------------------------------------------------------------------------
        */

        $alreadyPaid =
            $booking->payment_status === 'paid';


        /*
        |--------------------------------------------------------------------------
        | Get Payment Intent ID
        |--------------------------------------------------------------------------
        */

        $paymentIntentId = null;


        if (
            isset($session['payment_intent'])
        ) {

            if (
                is_array(
                    $session['payment_intent']
                )
            ) {

                $paymentIntentId =
                    $session['payment_intent']['id']
                    ?? null;

            } else {

                $paymentIntentId =
                    $session['payment_intent'];
            }
        }


        /*
        |--------------------------------------------------------------------------
        | Update Booking Payment
        |--------------------------------------------------------------------------
        */

        $booking->update([

            'payment_status' =>
                'paid',

            'status' =>
                'confirmed',

            'stripe_session_id' =>
                $session['id']
                ?? $sessionId,

            'stripe_payment_intent_id' =>
                $paymentIntentId,

            'paid_at' =>
                now(),

        ]);


        /*
        |--------------------------------------------------------------------------
        | Generate Invoice
        |--------------------------------------------------------------------------
        */

        if (!$booking->invoice_number) {

            $booking->update([

                'invoice_number' =>
                    'INV-' .
                    now()->format('Ymd') .
                    '-' .
                    str_pad(
                        $booking->id,
                        5,
                        '0',
                        STR_PAD_LEFT
                    ),

                'invoice_generated_at' =>
                    now(),

            ]);
        }


        /*
        |--------------------------------------------------------------------------
        | Send Confirmation Email Only Once
        |--------------------------------------------------------------------------
        */

        if (
            !$alreadyPaid &&
            $booking->customer
        ) {

            Mail::to(
                $booking->customer->email
            )->send(
                new BookingConfirmationMail(
                    $booking
                )
            );
        }


        /*
        |--------------------------------------------------------------------------
        | Success Page
        |--------------------------------------------------------------------------
        */

        return view(
            'payment.success',
            compact('booking')
        );
    }


    /**
     * Payment Cancel
     */
    public function cancel()
    {
        return view(
            'payment.cancel'
        );
    }
}