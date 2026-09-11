@extends('layouts.admin')

@section('title', 'Reports')

@section('content')

<style>

    .reports-page {
        width: 100%;
    }

    /* =========================
       HEADER
    ========================= */

    .reports-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
    }

    .reports-header h1 {
        margin: 0;
        font-size: 24px;
        font-weight: 600;
        color: #222;
    }

    .reports-header p {
        margin: 6px 0 0;
        font-size: 12px;
        color: #888;
    }

    .report-date {
        background: #fff;
        border: 1px solid #eee;
        padding: 10px 15px;
        border-radius: 7px;
        color: #666;
        font-size: 11px;
    }


    /* =========================
       STAT CARDS
    ========================= */

    .report-stats {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 18px;
        margin-bottom: 20px;
    }

    .report-card {
        background: #fff;
        border: 1px solid #eee;
        border-radius: 10px;
        padding: 20px;

        display: flex;
        justify-content: space-between;
        align-items: center;

        transition: 0.3s;
    }

    .report-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0,0,0,.06);
    }

    .report-card-content span {
        display: block;
        color: #999;
        font-size: 10px;
        margin-bottom: 8px;
    }

    .report-card-content h2 {
        margin: 0;
        font-size: 22px;
        font-weight: 600;
        color: #222;
    }

    .report-card-content small {
        display: block;
        margin-top: 6px;
        color: #999;
        font-size: 9px;
    }

    .report-icon {
        width: 45px;
        height: 45px;

        display: flex;
        align-items: center;
        justify-content: center;

        border-radius: 9px;

        background: #fff0eb;
        color: #f4512a;

        font-size: 18px;
    }


    /* =========================
       MAIN GRID
    ========================= */

    .reports-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 20px;
        margin-bottom: 20px;
    }

    .report-box {
        background: #fff;
        border: 1px solid #eee;
        border-radius: 10px;
        padding: 20px;
    }

    .report-box h3 {
        margin: 0 0 20px;
        font-size: 14px;
        font-weight: 600;
        color: #222;
    }


    /* =========================
       REVENUE
    ========================= */

    .revenue-main {
        display: flex;
        align-items: center;
        justify-content: space-between;

        padding: 15px;

        background: #fafafa;
        border-radius: 8px;

        margin-bottom: 15px;
    }

    .revenue-main span {
        display: block;
        color: #999;
        font-size: 10px;
        margin-bottom: 5px;
    }

    .revenue-main strong {
        font-size: 24px;
        font-weight: 600;
        color: #f4512a;
    }

    .revenue-list {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 10px;
    }

    .revenue-item {
        border: 1px solid #eee;
        border-radius: 7px;
        padding: 12px;
    }

    .revenue-item span {
        display: block;
        font-size: 9px;
        color: #999;
        margin-bottom: 6px;
    }

    .revenue-item strong {
        font-size: 13px;
        color: #333;
    }


    /* =========================
       BOOKING STATUS
    ========================= */

    .status-list {
        display: flex;
        flex-direction: column;
        gap: 15px;
    }

    .status-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .status-left {
        display: flex;
        align-items: center;
        gap: 8px;

        font-size: 10px;
        color: #555;
    }

    .status-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
    }

    .dot-paid {
        background: #27ae60;
    }

    .dot-pending {
        background: #f39c12;
    }

    .dot-cancelled {
        background: #e74c3c;
    }

    .status-count {
        font-size: 12px;
        font-weight: 600;
        color: #333;
    }


    /* =========================
       VEHICLE REPORT
    ========================= */

    .vehicle-list {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
    }

    .vehicle-item {
        border: 1px solid #eee;
        border-radius: 8px;
        padding: 14px;
    }

    .vehicle-item-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
    }

    .vehicle-item-name {
        font-size: 10px;
        color: #555;
    }

    .vehicle-item-count {
        font-size: 14px;
        font-weight: 600;
    }

    .vehicle-progress {
        width: 100%;
        height: 5px;
        background: #eee;
        border-radius: 10px;
        overflow: hidden;
    }

    .vehicle-progress-fill {
        height: 100%;
        border-radius: 10px;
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


    /* =========================
       CUSTOMER REPORT
    ========================= */

    .customer-report {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 15px;
    }

    .customer-report-item {
        border: 1px solid #eee;
        border-radius: 8px;
        padding: 15px;
    }

    .customer-report-item span {
        display: block;
        color: #999;
        font-size: 9px;
        margin-bottom: 7px;
    }

    .customer-report-item strong {
        font-size: 18px;
        font-weight: 600;
        color: #333;
    }


    /* =========================
       RECENT PAYMENTS
    ========================= */

    .table-wrapper {
        overflow-x: auto;
    }

    .report-table {
        width: 100%;
        border-collapse: collapse;
    }

    .report-table th {
        text-align: left;
        padding: 11px 10px;
        border-bottom: 1px solid #eee;

        color: #999;
        font-size: 9px;
        font-weight: 500;

        white-space: nowrap;
    }

    .report-table td {
        padding: 13px 10px;
        border-bottom: 1px solid #f3f3f3;

        font-size: 10px;
        color: #444;

        white-space: nowrap;
    }

    .report-table tr:last-child td {
        border-bottom: none;
    }

    .payment-status {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 20px;

        font-size: 8px;
        font-weight: 600;
    }

    .status-paid {
        background: #e9f8ef;
        color: #159957;
    }


    /* =========================
       EMPTY STATE
    ========================= */

    .empty-state {
        text-align: center;
        padding: 35px 10px;
        color: #999;
        font-size: 11px;
    }

    .empty-state i {
        display: block;
        font-size: 25px;
        margin-bottom: 10px;
        color: #ddd;
    }


    /* =========================
       RESPONSIVE
    ========================= */

    @media (max-width: 1100px) {

        .report-stats {
            grid-template-columns: repeat(2, 1fr);
        }

        .reports-grid {
            grid-template-columns: 1fr;
        }

    }

    @media (max-width: 700px) {

        .reports-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 12px;
        }

        .report-stats {
            grid-template-columns: 1fr;
        }

        .revenue-list {
            grid-template-columns: 1fr;
        }

        .vehicle-list {
            grid-template-columns: 1fr;
        }

        .customer-report {
            grid-template-columns: 1fr;
        }

    }

</style>


<div class="reports-page">


    {{-- =========================
         HEADER
    ========================== --}}

    <div class="reports-header">

        <div>

            <h1>
                Reports
            </h1>

            <p>
                Overview of your rental business performance.
            </p>

        </div>


        <div class="report-date">

            <i class="fa-regular fa-calendar"></i>

            {{ now()->format('d M Y') }}

        </div>

    </div>



    {{-- =========================
         STATISTICS
    ========================== --}}

    <div class="report-stats">


        {{-- CUSTOMERS --}}

        <div class="report-card">

            <div class="report-card-content">

                <span>
                    Total Customers
                </span>

                <h2>
                    {{ number_format($totalCustomers) }}
                </h2>

                <small>
                    {{ $newCustomersThisMonth }} new this month
                </small>

            </div>

            <div class="report-icon">

                <i class="fa-solid fa-users"></i>

            </div>

        </div>


        {{-- VEHICLES --}}

        <div class="report-card">

            <div class="report-card-content">

                <span>
                    Total Vehicles
                </span>

                <h2>
                    {{ number_format($totalVehicles) }}
                </h2>

                <small>
                    {{ $availableVehicles }} currently available
                </small>

            </div>

            <div class="report-icon">

                <i class="fa-solid fa-car"></i>

            </div>

        </div>


        {{-- BOOKINGS --}}

        <div class="report-card">

            <div class="report-card-content">

                <span>
                    Total Bookings
                </span>

                <h2>
                    {{ number_format($totalBookings) }}
                </h2>

                <small>
                    {{ $monthlyBookings }} this month
                </small>

            </div>

            <div class="report-icon">

                <i class="fa-solid fa-calendar-check"></i>

            </div>

        </div>


        {{-- NET REVENUE --}}

        <div class="report-card">

            <div class="report-card-content">

                <span>
                    Net Revenue
                </span>

                <h2>
                    ₹{{ number_format($netRevenue, 2) }}
                </h2>

                <small>
                    ₹{{ number_format($monthlyRevenue, 2) }} this month
                </small>

            </div>

            <div class="report-icon">

                <i class="fa-solid fa-indian-rupee-sign"></i>

            </div>

        </div>

    </div>



    {{-- =========================
         REVENUE + BOOKING STATUS
    ========================== --}}

    <div class="reports-grid">


        {{-- REVENUE REPORT --}}

        <div class="report-box">

            <h3>
                Revenue Overview
            </h3>


            <div class="revenue-main">

                <div>

                    <span>
                        Total Paid Revenue
                    </span>

                    <strong>
                        ₹{{ number_format($totalRevenue, 2) }}
                    </strong>

                </div>

                <i
                    class="fa-solid fa-chart-line"
                    style="font-size:24px;color:#f4512a;"
                ></i>

            </div>


            <div class="revenue-list">


                <div class="revenue-item">

                    <span>
                        This Month
                    </span>

                    <strong>
                        ₹{{ number_format($monthlyRevenue, 2) }}
                    </strong>

                </div>


                <div class="revenue-item">

                    <span>
                        Refunded
                    </span>

                    <strong>
                        ₹{{ number_format($refundedAmount, 2) }}
                    </strong>

                </div>


                <div class="revenue-item">

                    <span>
                        Net Revenue
                    </span>

                    <strong>
                        ₹{{ number_format($netRevenue, 2) }}
                    </strong>

                </div>


            </div>

        </div>



        {{-- BOOKING STATUS --}}

        <div class="report-box">

            <h3>
                Booking Status
            </h3>


            <div class="status-list">


                <div class="status-row">

                    <div class="status-left">

                        <span class="status-dot dot-paid"></span>

                        Paid

                    </div>

                    <div class="status-count">
                        {{ $paidBookings }}
                    </div>

                </div>


                <div class="status-row">

                    <div class="status-left">

                        <span class="status-dot dot-pending"></span>

                        Pending

                    </div>

                    <div class="status-count">
                        {{ $pendingBookings }}
                    </div>

                </div>


                <div class="status-row">

                    <div class="status-left">

                        <span class="status-dot dot-cancelled"></span>

                        Cancelled

                    </div>

                    <div class="status-count">
                        {{ $cancelledBookings }}
                    </div>

                </div>


                <div class="status-row">

                    <div class="status-left">

                        <span
                            class="status-dot"
                            style="background:#3498db;"
                        ></span>

                        Total

                    </div>

                    <div class="status-count">
                        {{ $totalBookings }}
                    </div>

                </div>


            </div>

        </div>

    </div>



    {{-- =========================
         VEHICLE + CUSTOMER
    ========================== --}}

    <div class="reports-grid">


        {{-- VEHICLE REPORT --}}

        <div class="report-box">

            <h3>
                Vehicle Status
            </h3>


            @php

                $vehicleTotal = max($totalVehicles, 1);

                $availablePercentage =
                    ($availableVehicles / $vehicleTotal) * 100;

                $rentedPercentage =
                    ($rentedVehicles / $vehicleTotal) * 100;

                $maintenancePercentage =
                    ($maintenanceVehicles / $vehicleTotal) * 100;

                $unavailablePercentage =
                    ($unavailableVehicles / $vehicleTotal) * 100;

            @endphp


            <div class="vehicle-list">


                {{-- AVAILABLE --}}

                <div class="vehicle-item">

                    <div class="vehicle-item-top">

                        <span class="vehicle-item-name">
                            Available
                        </span>

                        <strong class="vehicle-item-count">
                            {{ $availableVehicles }}
                        </strong>

                    </div>

                    <div class="vehicle-progress">

                        <div
                            class="vehicle-progress-fill available-fill"
                            style="width: {{ min($availablePercentage, 100) }}%;"
                        ></div>

                    </div>

                </div>


                {{-- RENTED --}}

                <div class="vehicle-item">

                    <div class="vehicle-item-top">

                        <span class="vehicle-item-name">
                            Rented
                        </span>

                        <strong class="vehicle-item-count">
                            {{ $rentedVehicles }}
                        </strong>

                    </div>

                    <div class="vehicle-progress">

                        <div
                            class="vehicle-progress-fill rented-fill"
                            style="width: {{ min($rentedPercentage, 100) }}%;"
                        ></div>

                    </div>

                </div>


                {{-- MAINTENANCE --}}

                <div class="vehicle-item">

                    <div class="vehicle-item-top">

                        <span class="vehicle-item-name">
                            Maintenance
                        </span>

                        <strong class="vehicle-item-count">
                            {{ $maintenanceVehicles }}
                        </strong>

                    </div>

                    <div class="vehicle-progress">

                        <div
                            class="vehicle-progress-fill maintenance-fill"
                            style="width: {{ min($maintenancePercentage, 100) }}%;"
                        ></div>

                    </div>

                </div>


                {{-- UNAVAILABLE --}}

                <div class="vehicle-item">

                    <div class="vehicle-item-top">

                        <span class="vehicle-item-name">
                            Unavailable
                        </span>

                        <strong class="vehicle-item-count">
                            {{ $unavailableVehicles }}
                        </strong>

                    </div>

                    <div class="vehicle-progress">

                        <div
                            class="vehicle-progress-fill unavailable-fill"
                            style="width: {{ min($unavailablePercentage, 100) }}%;"
                        ></div>

                    </div>

                </div>


            </div>

        </div>



        {{-- CUSTOMER REPORT --}}

        <div class="report-box">

            <h3>
                Customer Overview
            </h3>


            <div class="customer-report">


                <div class="customer-report-item">

                    <span>
                        Total Customers
                    </span>

                    <strong>
                        {{ number_format($totalCustomers) }}
                    </strong>

                </div>


                <div class="customer-report-item">

                    <span>
                        New This Month
                    </span>

                    <strong>
                        {{ number_format($newCustomersThisMonth) }}
                    </strong>

                </div>


            </div>

        </div>

    </div>



    {{-- =========================
         RECENT PAYMENTS
    ========================== --}}

    <div class="report-box">

        <h3>
            Recent Payments
        </h3>


        <div class="table-wrapper">

            <table class="report-table">

                <thead>

                    <tr>

                        <th>
                            BOOKING
                        </th>

                        <th>
                            CUSTOMER
                        </th>

                        <th>
                            VEHICLE
                        </th>

                        <th>
                            AMOUNT
                        </th>

                        <th>
                            STATUS
                        </th>

                        <th>
                            PAID DATE
                        </th>

                    </tr>

                </thead>


                <tbody>

                    @forelse($recentPayments as $payment)

                        <tr>

                            {{-- BOOKING --}}

                            <td>

                                {{ $payment->booking_number
                                    ?? '#' . $payment->id }}

                            </td>


                            {{-- CUSTOMER --}}

                            <td>

                                @if($payment->customer)

                                    {{ trim(
                                        ($payment->customer->first_name ?? '') .
                                        ' ' .
                                        ($payment->customer->last_name ?? '')
                                    ) ?: 'Customer' }}

                                @else

                                    N/A

                                @endif

                            </td>


                            {{-- VEHICLE --}}

                            <td>

                                @if($payment->vehicle)

                                    {{ $payment->vehicle->name
                                        ?? $payment->vehicle->vehicle_name
                                        ?? 'Vehicle #' . $payment->vehicle->id }}

                                @else

                                    N/A

                                @endif

                            </td>


                            {{-- AMOUNT --}}

                            <td>

                                ₹{{ number_format(
                                    $payment->total_amount ?? 0,
                                    2
                                ) }}

                            </td>


                            {{-- STATUS --}}

                            <td>

                                <span class="payment-status status-paid">
                                    Paid
                                </span>

                            </td>


                            {{-- DATE --}}

                            <td>

                                @if($payment->paid_at)

                                    {{ \Carbon\Carbon::parse(
                                        $payment->paid_at
                                    )->format('d M Y, h:i A') }}

                                @else

                                    N/A

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="6">

                                <div class="empty-state">

                                    <i class="fa-solid fa-receipt"></i>

                                    No payment records found.

                                </div>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>


</div>

@endsection