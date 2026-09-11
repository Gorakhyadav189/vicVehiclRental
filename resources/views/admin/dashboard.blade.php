@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')

<style>

    /* =========================================================
       DASHBOARD
    ========================================================= */

    .dashboard-page {
        width: 100%;
    }


    /* =========================================================
       PAGE HEADING
    ========================================================= */

    .dashboard-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
    }

    .dashboard-heading h1 {
        font-size: 24px;
        font-weight: 600;
        margin: 0;
    }

    .dashboard-heading p {
        color: #888;
        font-size: 12px;
        margin-top: 5px;
    }

    .date-box {
        background: #fff;
        border: 1px solid #eee;
        padding: 10px 15px;
        border-radius: 7px;
        color: #666;
        font-size: 11px;
    }


    /* =========================================================
       STAT CARDS
    ========================================================= */

    .dashboard-stats {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 18px;
        margin-bottom: 25px;
    }

    .dashboard-stat-card {
        background: #fff;
        border: 1px solid #eee;
        border-radius: 10px;
        padding: 20px;

        display: flex;
        justify-content: space-between;
        align-items: center;

        transition: 0.3s;
    }

    .dashboard-stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.06);
    }

    .stat-content span {
        display: block;
        color: #999;
        font-size: 11px;
        margin-bottom: 8px;
    }

    .stat-content h2 {
        font-size: 25px;
        font-weight: 600;
        margin: 0 0 7px;
    }

    .stat-growth {
        font-size: 9px;
        color: #22a06b;
    }

    .stat-icon {
        width: 48px;
        height: 48px;

        display: flex;
        align-items: center;
        justify-content: center;

        border-radius: 10px;

        background: #fff0eb;
        color: #f4512a;

        font-size: 19px;
    }


    /* =========================================================
       MAIN GRID
    ========================================================= */

    .dashboard-main-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 20px;
    }


    /* =========================================================
       CARD
    ========================================================= */

    .dashboard-box {
        background: #fff;
        border: 1px solid #eee;
        border-radius: 10px;
        padding: 20px;
    }

    .dashboard-box-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .dashboard-box-header h3 {
        font-size: 14px;
        font-weight: 600;
        margin: 0;
    }

    .dashboard-box-header a {
        color: #f4512a;
        font-size: 10px;
        font-weight: 600;
        text-decoration: none;
    }


    /* =========================================================
       BOOKING TABLE
    ========================================================= */

    .booking-table-wrapper {
        overflow-x: auto;
    }

    .booking-table {
        width: 100%;
        border-collapse: collapse;
    }

    .booking-table th {
        text-align: left;
        color: #999;
        font-size: 9px;
        font-weight: 500;
        padding: 10px;
        border-bottom: 1px solid #eee;
        white-space: nowrap;
    }

    .booking-table td {
        padding: 13px 10px;
        border-bottom: 1px solid #f1f1f1;
        font-size: 10px;
        white-space: nowrap;
    }

    .booking-table tbody tr:last-child td {
        border-bottom: none;
    }


    /* =========================================================
       CUSTOMER
    ========================================================= */

    .customer-info {
        display: flex;
        align-items: center;
        gap: 9px;
    }

    .customer-avatar {
        width: 30px;
        height: 30px;

        border-radius: 50%;

        display: flex;
        align-items: center;
        justify-content: center;

        background: #f4512a;
        color: #fff;

        font-size: 10px;
        font-weight: 600;

        flex-shrink: 0;
    }

    .customer-name {
        font-weight: 600;
        color: #333;
    }


    /* =========================================================
       STATUS
    ========================================================= */

    .booking-status {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 20px;
        font-size: 8px;
        font-weight: 600;
    }

    .status-confirmed {
        background: #e9f8ef;
        color: #159957;
    }

    .status-pending {
        background: #fff5dc;
        color: #d68b00;
    }

    .status-active {
        background: #e8f2ff;
        color: #2878d4;
    }

    .status-cancelled {
        background: #ffeaea;
        color: #d63636;
    }

    .status-completed {
        background: #e8f2ff;
        color: #2878d4;
    }


    /* =========================================================
       VEHICLE AVAILABILITY
    ========================================================= */

    .vehicle-status-item {
        margin-bottom: 20px;
    }

    .vehicle-status-item:last-child {
        margin-bottom: 0;
    }

    .vehicle-status-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 8px;
    }

    .vehicle-status-name {
        display: flex;
        align-items: center;
        gap: 9px;
    }

    .vehicle-status-icon {
        width: 32px;
        height: 32px;

        display: flex;
        align-items: center;
        justify-content: center;

        border-radius: 7px;

        background: #fff0eb;
        color: #f4512a;

        font-size: 13px;
    }

    .vehicle-status-name span {
        font-size: 10px;
        font-weight: 500;
    }

    .vehicle-count {
        font-size: 13px;
        font-weight: 600;
    }

    .progress-bar {
        width: 100%;
        height: 6px;
        background: #f0f0f0;
        border-radius: 10px;
        overflow: hidden;
    }

    .progress-fill {
        height: 100%;
        border-radius: 10px;
        transition: width 0.5s ease;
    }

    .available-fill {
        background: #27ae60;
    }

    .rented-fill {
        background: #3498db;
    }

    .maintenance-fill {
        background: #f39c12;
    }

    .unavailable-fill {
        background: #e74c3c;
    }


    /* =========================================================
       QUICK ACTIONS
    ========================================================= */

    .quick-actions {
        margin-top: 20px;
    }

    .quick-actions h3 {
        font-size: 14px;
        margin-bottom: 15px;
    }

    .quick-action-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 10px;
    }

    .quick-action {
        border: 1px solid #eee;
        border-radius: 8px;
        padding: 14px;

        display: flex;
        align-items: center;
        gap: 10px;

        color: #444;
        transition: 0.3s;

        text-decoration: none;
    }

    .quick-action:hover {
        border-color: #f4512a;
        color: #f4512a;
    }

    .quick-action i {
        color: #f4512a;
    }

    .quick-action span {
        font-size: 10px;
    }


    /* =========================================================
       EMPTY STATE
    ========================================================= */

    .empty-dashboard {
        text-align: center;
        padding: 35px 20px;
        color: #999;
        font-size: 11px;
    }


    /* =========================================================
       RESPONSIVE
    ========================================================= */

    @media (max-width: 1100px) {

        .dashboard-stats {
            grid-template-columns: repeat(2, 1fr);
        }

        .dashboard-main-grid {
            grid-template-columns: 1fr;
        }

    }


    @media (max-width: 700px) {

        .dashboard-heading {
            align-items: flex-start;
            flex-direction: column;
            gap: 12px;
        }

        .dashboard-stats {
            grid-template-columns: 1fr;
        }

        .quick-action-grid {
            grid-template-columns: 1fr;
        }

    }

</style>


<div class="dashboard-page">


    <!-- =====================================================
         PAGE HEADING
    ====================================================== -->

    <div class="dashboard-heading">

        <div>

            <h1>
                Dashboard
            </h1>

            <p>
                Welcome back! Here's what's happening with your rental business.
            </p>

        </div>


        <div class="date-box">

            <i class="fa-regular fa-calendar"></i>

            {{ now()->format('d M Y') }}

        </div>

    </div>



    <!-- =====================================================
         STATISTICS
    ====================================================== -->

    <div class="dashboard-stats">


        <!-- CUSTOMERS -->

        <div class="dashboard-stat-card">

            <div class="stat-content">

                <span>
                    Total Customers
                </span>

                <h2>
                    {{ number_format($totalCustomers) }}
                </h2>

                <div class="stat-growth">

                    <i class="fa-solid fa-arrow-up"></i>

                    {{ number_format($customersThisMonth) }}
                    this month

                </div>

            </div>


            <div class="stat-icon">

                <i class="fa-solid fa-users"></i>

            </div>

        </div>



        <!-- VEHICLES -->

        <div class="dashboard-stat-card">

            <div class="stat-content">

                <span>
                    Total Vehicles
                </span>

                <h2>
                    {{ number_format($totalVehicles) }}
                </h2>

                <div class="stat-growth">

                    <i class="fa-solid fa-arrow-up"></i>

                    {{ number_format($newVehiclesThisMonth) }}
                    new this month

                </div>

            </div>


            <div class="stat-icon">

                <i class="fa-solid fa-car"></i>

            </div>

        </div>



        <!-- BOOKINGS -->

        <div class="dashboard-stat-card">

            <div class="stat-content">

                <span>
                    Total Bookings
                </span>

                <h2>
                    {{ number_format($totalBookings) }}
                </h2>

                <div class="stat-growth">

                    <i class="fa-solid fa-arrow-up"></i>

                    {{ number_format($bookingsThisMonth) }}
                    this month

                </div>

            </div>


            <div class="stat-icon">

                <i class="fa-solid fa-calendar-check"></i>

            </div>

        </div>



        <!-- REVENUE -->

        <div class="dashboard-stat-card">

            <div class="stat-content">

                <span>
                    Total Revenue
                </span>

                <h2>
                    ₹{{ number_format($totalRevenue, 2) }}
                </h2>

                <div class="stat-growth">

                    <i class="fa-solid fa-arrow-up"></i>

                    ₹{{ number_format($monthlyRevenue, 2) }}
                    this month

                </div>

            </div>


            <div class="stat-icon">

                <i class="fa-solid fa-indian-rupee-sign"></i>

            </div>

        </div>


    </div>



    <!-- =====================================================
         MAIN DASHBOARD
    ====================================================== -->

    <div class="dashboard-main-grid">


        <!-- =================================================
             RECENT BOOKINGS
        ================================================== -->

        <div class="dashboard-box">


            <div class="dashboard-box-header">

                <h3>
                    Recent Bookings
                </h3>

                <a href="{{ route('admin.bookings.index') }}">

                    View All

                    <i class="fa-solid fa-arrow-right"></i>

                </a>

            </div>


            <div class="booking-table-wrapper">

                <table class="booking-table">

                    <thead>

                        <tr>

                            <th>
                                CUSTOMER
                            </th>

                            <th>
                                VEHICLE
                            </th>

                            <th>
                                PICKUP DATE
                            </th>

                            <th>
                                AMOUNT
                            </th>

                            <th>
                                STATUS
                            </th>

                        </tr>

                    </thead>


                    <tbody>

                        @forelse($recentBookings as $booking)

                            <tr>

                                <!-- CUSTOMER -->

                                <td>

                                    <div class="customer-info">

                                        <div class="customer-avatar">

                                            {{
                                                strtoupper(
                                                    substr(
                                                        $booking->customer->first_name
                                                        ?? 'U',
                                                        0,
                                                        1
                                                    )
                                                )
                                            }}

                                        </div>


                                        <span class="customer-name">

                                            {{
                                                $booking->customer->first_name
                                                ?? 'Unknown'
                                            }}

                                            {{
                                                $booking->customer->last_name
                                                ?? ''
                                            }}

                                        </span>

                                    </div>

                                </td>


                                <!-- VEHICLE -->

                                <td>

                                    {{ $booking->vehicle->name ?? 'N/A' }}

                                </td>


                                <!-- PICKUP DATE -->

                                <td>

                                    {{ $booking->pickup_date
                                        ? \Carbon\Carbon::parse(
                                            $booking->pickup_date
                                        )->format('d M Y')
                                        : 'N/A'
                                    }}

                                </td>


                                <!-- AMOUNT -->

                                <td>

                                    ₹{{ number_format(
                                        $booking->total_amount  ?? 0,
                                        2
                                    ) }}

                                </td>


                                <!-- STATUS -->

                                <td>

                                    @php

                                        $status =
                                            strtolower(
                                                $booking->status
                                                ?? 'pending'
                                            );

                                        $statusClass =
                                            match ($status) {

                                                'confirmed' =>
                                                    'status-confirmed',

                                                'active' =>
                                                    'status-active',

                                                'cancelled' =>
                                                    'status-cancelled',

                                                'completed' =>
                                                    'status-completed',

                                                default =>
                                                    'status-pending',

                                            };

                                    @endphp


                                    <span
                                        class="booking-status {{ $statusClass }}"
                                    >

                                        {{ ucfirst($status) }}

                                    </span>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td
                                    colspan="5"
                                    class="empty-dashboard"
                                >

                                    No bookings found.

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>


        </div>



        <!-- =================================================
             VEHICLE AVAILABILITY
        ================================================== -->

        <div class="dashboard-box">


            <div class="dashboard-box-header">

                <h3>
                    Vehicle Availability
                </h3>

                <a href="{{ route('admin.vehicles.index') }}">
                    Manage
                </a>

            </div>


            <!-- AVAILABLE -->

            <div class="vehicle-status-item">

                <div class="vehicle-status-top">

                    <div class="vehicle-status-name">

                        <div class="vehicle-status-icon">

                            <i class="fa-solid fa-car"></i>

                        </div>

                        <span>
                            Available
                        </span>

                    </div>

                    <div class="vehicle-count">

                        {{ $availableVehicles }}

                    </div>

                </div>


                <div class="progress-bar">

                    <div
                        class="progress-fill available-fill"
                        style="width: {{ $availablePercentage }}%;"
                    ></div>

                </div>

            </div>



            <!-- RENTED -->

            <div class="vehicle-status-item">

                <div class="vehicle-status-top">

                    <div class="vehicle-status-name">

                        <div class="vehicle-status-icon">

                            <i class="fa-solid fa-key"></i>

                        </div>

                        <span>
                            Rented
                        </span>

                    </div>

                    <div class="vehicle-count">

                        {{ $rentedVehicles }}

                    </div>

                </div>


                <div class="progress-bar">

                    <div
                        class="progress-fill rented-fill"
                        style="width: {{ $rentedPercentage }}%;"
                    ></div>

                </div>

            </div>



            <!-- MAINTENANCE -->

            <div class="vehicle-status-item">

                <div class="vehicle-status-top">

                    <div class="vehicle-status-name">

                        <div class="vehicle-status-icon">

                            <i class="fa-solid fa-screwdriver-wrench"></i>

                        </div>

                        <span>
                            Maintenance
                        </span>

                    </div>

                    <div class="vehicle-count">

                        {{ $maintenanceVehicles }}

                    </div>

                </div>


                <div class="progress-bar">

                    <div
                        class="progress-fill maintenance-fill"
                        style="width: {{ $maintenancePercentage }}%;"
                    ></div>

                </div>

            </div>



            <!-- UNAVAILABLE -->

            <div class="vehicle-status-item">

                <div class="vehicle-status-top">

                    <div class="vehicle-status-name">

                        <div class="vehicle-status-icon">

                            <i class="fa-solid fa-ban"></i>

                        </div>

                        <span>
                            Unavailable
                        </span>

                    </div>

                    <div class="vehicle-count">

                        {{ $unavailableVehicles }}

                    </div>

                </div>


                <div class="progress-bar">

                    <div
                        class="progress-fill unavailable-fill"
                        style="width: {{ $unavailablePercentage }}%;"
                    ></div>

                </div>

            </div>


        </div>


    </div>



    <!-- =====================================================
         QUICK ACTIONS
    ====================================================== -->

    <div class="quick-actions">

        <h3>
            Quick Actions
        </h3>


        <div class="quick-action-grid">


            <!-- ADD VEHICLE -->

            <a
                href="{{ route('admin.vehicles.create') }}"
                class="quick-action"
            >

                <i class="fa-solid fa-plus"></i>

                <span>
                    Add New Vehicle
                </span>

            </a>



            <!-- BOOKINGS -->

            <a
                href="{{ route('admin.bookings.create') }}"
                class="quick-action"
            >

                <i class="fa-solid fa-calendar-plus"></i>

                <span>
                    Create Booking
                </span>

            </a>



            <!-- CUSTOMERS -->

            <a
                href="{{ route('admin.customers.index') }}"
                class="quick-action"
            >

                <i class="fa-solid fa-user-plus"></i>

                <span>
                    Manage Customers
                </span>

            </a>



            <!-- REPORT -->

            <a
                href="{{ route('admin.bookings.index') }}"
                class="quick-action"
            >

                <i class="fa-solid fa-file-invoice"></i>

                <span>
                    View Bookings Report
                </span>

            </a>


        </div>

    </div>


</div>

@endsection