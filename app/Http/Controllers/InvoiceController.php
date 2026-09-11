<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Support\Facades\Auth;

class InvoiceController extends Controller
{
    /**
     * Show invoice
     */
    public function show(Booking $booking)
    {
        // Security
        if ($booking->user_id !== Auth::id()) {
            abort(403);
        }

        // Invoice only available after payment
        if ($booking->payment_status !== 'paid') {
            return redirect()
                ->route('booking.summary', $booking->id)
                ->with(
                    'error',
                    'Invoice is available only after successful payment.'
                );
        }

        // Generate invoice number if missing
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

                'invoice_generated_at' => now(),
            ]);
        }

        $booking->load([
            'vehicle',
            'customer'
        ]);

        return view(
            'invoice.show',
            compact('booking')
        );
    }
}