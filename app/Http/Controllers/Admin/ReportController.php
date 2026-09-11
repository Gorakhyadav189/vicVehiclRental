<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Support\Carbon;

class ReportController extends Controller
{
    /**
     * Admin Reports
     */
    public function index()
    {
        /*
        |--------------------------------------------------------------------------
        | Date
        |--------------------------------------------------------------------------
        */

        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth = Carbon::now()->endOfMonth();


        /*
        |--------------------------------------------------------------------------
        | Customers
        |--------------------------------------------------------------------------
        */

        $totalCustomers = User::where('role', '!=', 'admin')->count();

        $newCustomersThisMonth = User::where('role', '!=', 'admin')
            ->whereBetween('created_at', [
                $startOfMonth,
                $endOfMonth
            ])
            ->count();


        /*
        |--------------------------------------------------------------------------
        | Vehicles
        |--------------------------------------------------------------------------
        */

        $totalVehicles = Vehicle::count();

        $availableVehicles = Vehicle::where(
            'status',
            'available'
        )->count();

        $rentedVehicles = Vehicle::where(
            'status',
            'rented'
        )->count();

        $maintenanceVehicles = Vehicle::where(
            'status',
            'maintenance'
        )->count();

        $unavailableVehicles = Vehicle::where(
            'status',
            'unavailable'
        )->count();


        /*
        |--------------------------------------------------------------------------
        | Bookings
        |--------------------------------------------------------------------------
        */

        $totalBookings = Booking::count();

        $paidBookings = Booking::where(
            'payment_status',
            'paid'
        )->count();

        $pendingBookings = Booking::where(
            'payment_status',
            'pending'
        )->count();

        $cancelledBookings = Booking::where(
            'status',
            'cancelled'
        )->count();


        /*
        |--------------------------------------------------------------------------
        | Revenue
        |--------------------------------------------------------------------------
        */

        $totalRevenue = Booking::where(
            'payment_status',
            'paid'
        )->sum('total_amount');

        $refundedAmount = Booking::whereNotNull(
            'stripe_refund_id'
        )->sum('refund_amount');

        $netRevenue = $totalRevenue - $refundedAmount;


        /*
        |--------------------------------------------------------------------------
        | Monthly Revenue
        |--------------------------------------------------------------------------
        */

        $monthlyRevenue = Booking::where(
            'payment_status',
            'paid'
        )
            ->whereBetween('paid_at', [
                $startOfMonth,
                $endOfMonth
            ])
            ->sum('total_amount');


        /*
        |--------------------------------------------------------------------------
        | Recent Payments
        |--------------------------------------------------------------------------
        */

        $recentPayments = Booking::with([
            'customer',
            'vehicle'
        ])
            ->where('payment_status', 'paid')
            ->latest('paid_at')
            ->take(10)
            ->get();


        /*
        |--------------------------------------------------------------------------
        | Monthly Bookings
        |--------------------------------------------------------------------------
        */

        $monthlyBookings = Booking::whereBetween(
            'created_at',
            [
                $startOfMonth,
                $endOfMonth
            ]
        )->count();


        /*
        |--------------------------------------------------------------------------
        | Send Data To View
        |--------------------------------------------------------------------------
        */

        return view('admin.reports.index', compact(

            'totalCustomers',
            'newCustomersThisMonth',

            'totalVehicles',
            'availableVehicles',
            'rentedVehicles',
            'maintenanceVehicles',
            'unavailableVehicles',

            'totalBookings',
            'paidBookings',
            'pendingBookings',
            'cancelledBookings',

            'totalRevenue',
            'refundedAmount',
            'netRevenue',
            'monthlyRevenue',

            'monthlyBookings',
            'recentPayments'

        ));
    }
}