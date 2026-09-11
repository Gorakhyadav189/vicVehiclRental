<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    /**
     * Display all payments
     */
    public function index(Request $request)
    {
        $query = Booking::with([
            'customer',
            'vehicle'
        ])
        ->whereIn('payment_status', [
            'paid',
            'pending',
            'failed',
            'refunded'
        ]);

        /*
        |--------------------------------------------------------------------------
        | Search
        |--------------------------------------------------------------------------
        */

        if ($request->filled('search')) {

            $search = $request->search;

            $query->where(function ($q) use ($search) {

                $q->where('booking_number', 'like', "%{$search}%")
                    ->orWhere('payment_status', 'like', "%{$search}%");

                $q->orWhereHas('customer', function ($customer) use ($search) {

                    $customer->where('first_name', 'like', "%{$search}%")
                        ->orWhere('last_name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");

                });

                $q->orWhereHas('vehicle', function ($vehicle) use ($search) {

                    $vehicle->where('name', 'like', "%{$search}%");

                });

            });
        }


        /*
        |--------------------------------------------------------------------------
        | Payment Status Filter
        |--------------------------------------------------------------------------
        */

        if ($request->filled('status')) {

            $query->where(
                'payment_status',
                $request->status
            );
        }


        /*
        |--------------------------------------------------------------------------
        | Payments
        |--------------------------------------------------------------------------
        */

        $payments = $query
            ->latest('paid_at')
            ->paginate(10)
            ->withQueryString();


        /*
        |--------------------------------------------------------------------------
        | Statistics
        |--------------------------------------------------------------------------
        */

        $totalPayments = Booking::where(
            'payment_status',
            'paid'
        )->count();


        $totalRevenue = Booking::where(
            'payment_status',
            'paid'
        )->sum('total_amount');


        $pendingPayments = Booking::where(
            'payment_status',
            'pending'
        )->count();


        $refundedAmount = Booking::where(
            'payment_status',
            'refunded'
        )->sum('refund_amount');


        return view(
            'admin.payments.index',
            compact(
                'payments',
                'totalPayments',
                'totalRevenue',
                'pendingPayments',
                'refundedAmount'
            )
        );
    }


    /**
     * Show payment details
     */
    public function show(Booking $booking)
    {
        $booking->load([
            'customer',
            'vehicle'
        ]);

        return view(
            'admin.payments.show',
            compact('booking')
        );
    }
}