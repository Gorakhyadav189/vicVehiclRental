<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\Booking;

class DashboardController extends Controller
{
    /**
     * Admin Dashboard
     */
    public function index()
    {
        /*
        |--------------------------------------------------------------------------
        | Current Date
        |--------------------------------------------------------------------------
        */

        $today = now();


        /*
        |--------------------------------------------------------------------------
        | CUSTOMERS
        |--------------------------------------------------------------------------
        */

        $totalCustomers = User::where(
            'role',
            '!=',
            'admin'
        )->count();


        $customersThisMonth = User::where(
            'role',
            '!=',
            'admin'
        )
            ->whereMonth(
                'created_at',
                $today->month
            )
            ->whereYear(
                'created_at',
                $today->year
            )
            ->count();


        /*
        |--------------------------------------------------------------------------
        | VEHICLES
        |--------------------------------------------------------------------------
        */

        $totalVehicles = Vehicle::count();


        $newVehiclesThisMonth = Vehicle::whereMonth(
            'created_at',
            $today->month
        )
            ->whereYear(
                'created_at',
                $today->year
            )
            ->count();


        /*
        |--------------------------------------------------------------------------
        | BOOKINGS
        |--------------------------------------------------------------------------
        */

        $totalBookings = Booking::count();


        $bookingsThisMonth = Booking::whereMonth(
            'created_at',
            $today->month
        )
            ->whereYear(
                'created_at',
                $today->year
            )
            ->count();


        /*
        |--------------------------------------------------------------------------
        | REVENUE
        |--------------------------------------------------------------------------
        |
        | Your database column is total_amount.
        |
        */

        $totalRevenue = Booking::where(
            'payment_status',
            'paid'
        )->sum('total_amount');


        /*
        |--------------------------------------------------------------------------
        | MONTHLY REVENUE
        |--------------------------------------------------------------------------
        */

        $monthlyRevenue = Booking::where(
            'payment_status',
            'paid'
        )
            ->whereNotNull('paid_at')
            ->whereMonth(
                'paid_at',
                $today->month
            )
            ->whereYear(
                'paid_at',
                $today->year
            )
            ->sum('total_amount');


        /*
        |--------------------------------------------------------------------------
        | RECENT BOOKINGS
        |--------------------------------------------------------------------------
        */

        $recentBookings = Booking::with([
            'customer',
            'vehicle'
        ])
            ->latest()
            ->take(5)
            ->get();


        /*
        |--------------------------------------------------------------------------
        | VEHICLE AVAILABILITY
        |--------------------------------------------------------------------------
        */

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
        | TOTAL VEHICLES FOR PERCENTAGE
        |--------------------------------------------------------------------------
        */

        $vehicleTotal =
            $availableVehicles +
            $rentedVehicles +
            $maintenanceVehicles +
            $unavailableVehicles;


        /*
        |--------------------------------------------------------------------------
        | VEHICLE PERCENTAGES
        |--------------------------------------------------------------------------
        */

        $availablePercentage = $vehicleTotal > 0
            ? round(
                ($availableVehicles / $vehicleTotal) * 100
            )
            : 0;


        $rentedPercentage = $vehicleTotal > 0
            ? round(
                ($rentedVehicles / $vehicleTotal) * 100
            )
            : 0;


        $maintenancePercentage = $vehicleTotal > 0
            ? round(
                ($maintenanceVehicles / $vehicleTotal) * 100
            )
            : 0;


        $unavailablePercentage = $vehicleTotal > 0
            ? round(
                ($unavailableVehicles / $vehicleTotal) * 100
            )
            : 0;


        /*
        |--------------------------------------------------------------------------
        | SEND DATA TO VIEW
        |--------------------------------------------------------------------------
        */

        return view(
            'admin.dashboard',
            compact(
                'totalCustomers',
                'customersThisMonth',

                'totalVehicles',
                'newVehiclesThisMonth',

                'totalBookings',
                'bookingsThisMonth',

                'totalRevenue',
                'monthlyRevenue',

                'recentBookings',

                'availableVehicles',
                'rentedVehicles',
                'maintenanceVehicles',
                'unavailableVehicles',

                'availablePercentage',
                'rentedPercentage',
                'maintenancePercentage',
                'unavailablePercentage'
            )
        );
    }
}