@extends('layouts.admin')

@section('title', 'Payments')

@section('content')

<style>

    /* =========================================
       PAYMENTS PAGE
    ========================================= */

    .payments-page {
        width: 100%;
    }

    .payments-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
    }

    .payments-heading h1 {
        margin: 0;
        font-size: 24px;
        font-weight: 600;
        color: #222;
    }

    .payments-heading p {
        margin: 5px 0 0;
        color: #888;
        font-size: 12px;
    }


    /* =========================================
       STAT CARDS
    ========================================= */

    .payment-stats {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 18px;
        margin-bottom: 25px;
    }

    .payment-stat-card {
        background: #fff;
        border: 1px solid #eee;
        border-radius: 10px;
        padding: 20px;

        display: flex;
        justify-content: space-between;
        align-items: center;

        transition: 0.3s;
    }

    .payment-stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.06);
    }

    .payment-stat-content span {
        display: block;
        color: #999;
        font-size: 11px;
        margin-bottom: 8px;
    }

    .payment-stat-content h2 {
        margin: 0;
        font-size: 24px;
        font-weight: 600;
        color: #222;
    }

    .payment-stat-icon {
        width: 46px;
        height: 46px;

        display: flex;
        align-items: center;
        justify-content: center;

        border-radius: 10px;

        background: #fff0eb;
        color: #f4512a;

        font-size: 18px;
    }


    /* =========================================
       PAYMENT CARD
    ========================================= */

    .payments-box {
        background: #fff;
        border: 1px solid #eee;
        border-radius: 10px;
        padding: 20px;
    }


    /* =========================================
       HEADER
    ========================================= */

    .payments-box-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .payments-box-header h3 {
        margin: 0;
        font-size: 15px;
        font-weight: 600;
        color: #222;
    }

    .payments-count {
        font-size: 10px;
        color: #999;
    }


    /* =========================================
       FILTERS
    ========================================= */

    .payment-filters {
        display: flex;
        gap: 10px;
        margin-bottom: 20px;
    }

    .payment-search {
        flex: 1;
        position: relative;
    }

    .payment-search i {
        position: absolute;
        left: 13px;
        top: 50%;
        transform: translateY(-50%);
        color: #aaa;
        font-size: 12px;
    }

    .payment-search input {
        width: 100%;
        height: 40px;

        border: 1px solid #eee;
        border-radius: 7px;

        padding: 0 15px 0 35px;

        font-size: 11px;
        outline: none;

        box-sizing: border-box;
    }

    .payment-search input:focus {
        border-color: #f4512a;
    }

    .payment-status-filter select {
        height: 40px;
        min-width: 140px;

        border: 1px solid #eee;
        border-radius: 7px;

        padding: 0 12px;

        font-size: 11px;
        color: #555;

        background: #fff;
        outline: none;
    }

    .payment-status-filter select:focus {
        border-color: #f4512a;
    }

    .filter-button {
        height: 40px;

        padding: 0 18px;

        border: none;
        border-radius: 7px;

        background: #f4512a;
        color: #fff;

        font-size: 11px;
        font-weight: 600;

        cursor: pointer;
    }

    .filter-button:hover {
        background: #dc431f;
    }

    .clear-filter {
        display: flex;
        align-items: center;

        height: 40px;

        padding: 0 15px;

        border: 1px solid #eee;
        border-radius: 7px;

        color: #777;

        font-size: 11px;

        text-decoration: none;
    }

    .clear-filter:hover {
        color: #f4512a;
        border-color: #f4512a;
    }


    /* =========================================
       TABLE
    ========================================= */

    .payment-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .payment-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 850px;
    }

    .payment-table th {
        text-align: left;

        padding: 12px 10px;

        border-bottom: 1px solid #eee;

        color: #999;

        font-size: 9px;
        font-weight: 500;

        white-space: nowrap;
    }

    .payment-table td {
        padding: 14px 10px;

        border-bottom: 1px solid #f3f3f3;

        font-size: 10px;

        color: #555;

        white-space: nowrap;
    }

    .payment-table tbody tr:last-child td {
        border-bottom: none;
    }

    .payment-table tbody tr:hover {
        background: #fafafa;
    }


    /* =========================================
       BOOKING
    ========================================= */

    .booking-number {
        color: #f4512a;
        font-weight: 600;
    }


    /* =========================================
       CUSTOMER
    ========================================= */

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

    .customer-details {
        display: flex;
        flex-direction: column;
        gap: 3px;
    }

    .customer-name {
        font-size: 10px;
        font-weight: 600;
        color: #333;
    }

    .customer-email {
        font-size: 9px;
        color: #999;
    }


    /* =========================================
       VEHICLE
    ========================================= */

    .vehicle-name {
        font-weight: 500;
        color: #333;
    }


    /* =========================================
       AMOUNT
    ========================================= */

    .payment-amount {
        font-weight: 600;
        color: #222;
    }


    /* =========================================
       STATUS
    ========================================= */

    .payment-status {
        display: inline-flex;

        align-items: center;
        gap: 5px;

        padding: 5px 9px;

        border-radius: 20px;

        font-size: 8px;
        font-weight: 600;
    }

    .payment-status i {
        font-size: 7px;
    }

    .payment-paid {
        background: #e9f8ef;
        color: #159957;
    }

    .payment-pending {
        background: #fff5dc;
        color: #d68b00;
    }

    .payment-failed {
        background: #ffeaea;
        color: #d63636;
    }

    .payment-refunded {
        background: #eeeaff;
        color: #6d4aff;
    }

    .payment-default {
        background: #f2f2f2;
        color: #777;
    }


    /* =========================================
       DATE
    ========================================= */

    .payment-date {
        color: #777;
    }


    /* =========================================
       ACTION
    ========================================= */

    .payment-action {
        width: 30px;
        height: 30px;

        display: inline-flex;

        align-items: center;
        justify-content: center;

        border: 1px solid #eee;
        border-radius: 6px;

        color: #777;

        text-decoration: none;

        transition: 0.2s;
    }

    .payment-action:hover {
        border-color: #f4512a;
        color: #f4512a;
        background: #fff8f5;
    }


    /* =========================================
       EMPTY STATE
    ========================================= */

    .payment-empty {
        text-align: center;
        padding: 50px 20px;
    }

    .payment-empty-icon {
        width: 55px;
        height: 55px;

        margin: 0 auto 15px;

        border-radius: 50%;

        display: flex;
        align-items: center;
        justify-content: center;

        background: #fff0eb;
        color: #f4512a;

        font-size: 20px;
    }

    .payment-empty h3 {
        margin: 0 0 7px;

        font-size: 14px;
        font-weight: 600;

        color: #333;
    }

    .payment-empty p {
        margin: 0;

        font-size: 10px;

        color: #999;
    }


    /* =========================================
       PAGINATION
    ========================================= */

    .payment-pagination {
        margin-top: 20px;
    }


    /* =========================================
       RESPONSIVE
    ========================================= */

    @media (max-width: 1100px) {

        .payment-stats {
            grid-template-columns: repeat(2, 1fr);
        }

    }


    @media (max-width: 700px) {

        .payments-heading {
            align-items: flex-start;
            flex-direction: column;
            gap: 10px;
        }

        .payment-stats {
            grid-template-columns: 1fr;
        }

        .payment-filters {
            flex-direction: column;
        }

        .payment-status-filter select,
        .filter-button,
        .clear-filter {
            width: 100%;
        }

    }

</style>


<div class="payments-page">


    {{-- =========================================
         PAGE HEADER
    ========================================== --}}

    <div class="payments-heading">

        <div>

            <h1>
                Payments
            </h1>

            <p>
                Manage and monitor all customer payments.
            </p>

        </div>

    </div>



    {{-- =========================================
         STATISTICS
    ========================================== --}}

    <div class="payment-stats">


        {{-- TOTAL PAYMENTS --}}

        <div class="payment-stat-card">

            <div class="payment-stat-content">

                <span>
                    Total Paid Payments
                </span>

                <h2>
                    {{ number_format($totalPayments) }}
                </h2>

            </div>

            <div class="payment-stat-icon">

                <i class="fa-solid fa-credit-card"></i>

            </div>

        </div>



        {{-- TOTAL REVENUE --}}

        <div class="payment-stat-card">

            <div class="payment-stat-content">

                <span>
                    Total Revenue
                </span>

                <h2>
                    ₹{{ number_format($totalRevenue, 2) }}
                </h2>

            </div>

            <div class="payment-stat-icon">

                <i class="fa-solid fa-indian-rupee-sign"></i>

            </div>

        </div>



        {{-- PENDING --}}

        <div class="payment-stat-card">

            <div class="payment-stat-content">

                <span>
                    Pending Payments
                </span>

                <h2>
                    {{ number_format($pendingPayments) }}
                </h2>

            </div>

            <div class="payment-stat-icon">

                <i class="fa-solid fa-clock"></i>

            </div>

        </div>



        {{-- REFUNDED --}}

        <div class="payment-stat-card">

            <div class="payment-stat-content">

                <span>
                    Refunded Amount
                </span>

                <h2>
                    ₹{{ number_format($refundedAmount, 2) }}
                </h2>

            </div>

            <div class="payment-stat-icon">

                <i class="fa-solid fa-rotate-left"></i>

            </div>

        </div>


    </div>



    {{-- =========================================
         PAYMENT TABLE
    ========================================== --}}

    <div class="payments-box">


        <div class="payments-box-header">

            <h3>
                Payment Transactions
            </h3>

            <span class="payments-count">

                {{ $payments->total() }}
                {{ $payments->total() == 1 ? 'Payment' : 'Payments' }}

            </span>

        </div>



        {{-- =====================================
             FILTERS
        ====================================== --}}

        <form
            method="GET"
            action="{{ route('admin.payments.index') }}"
            class="payment-filters"
        >

            <div class="payment-search">

                <i class="fa-solid fa-magnifying-glass"></i>

                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search booking, customer or email..."
                >

            </div>


            <div class="payment-status-filter">

                <select name="status">

                    <option value="">
                        All Status
                    </option>

                    <option
                        value="paid"
                        {{ request('status') === 'paid' ? 'selected' : '' }}
                    >
                        Paid
                    </option>

                    <option
                        value="pending"
                        {{ request('status') === 'pending' ? 'selected' : '' }}
                    >
                        Pending
                    </option>

                    <option
                        value="failed"
                        {{ request('status') === 'failed' ? 'selected' : '' }}
                    >
                        Failed
                    </option>

                    <option
                        value="refunded"
                        {{ request('status') === 'refunded' ? 'selected' : '' }}
                    >
                        Refunded
                    </option>

                </select>

            </div>


            <button
                type="submit"
                class="filter-button"
            >
                Filter
            </button>


            @if(request()->filled('search') || request()->filled('status'))

                <a
                    href="{{ route('admin.payments.index') }}"
                    class="clear-filter"
                >
                    Clear
                </a>

            @endif

        </form>



        {{-- =====================================
             TABLE
        ====================================== --}}

        @if($payments->count())


            <div class="payment-table-wrapper">

                <table class="payment-table">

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
                                PAID AT
                            </th>

                            <th>
                                ACTION
                            </th>

                        </tr>

                    </thead>


                    <tbody>

                        @foreach($payments as $payment)


                            @php

                                $customer = $payment->customer;

                                $vehicle = $payment->vehicle;

                                $customerName = $customer
                                    ? trim(
                                        ($customer->first_name ?? '') .
                                        ' ' .
                                        ($customer->last_name ?? '')
                                    )
                                    : 'Unknown Customer';

                                $initial = strtoupper(
                                    substr(
                                        $customerName,
                                        0,
                                        1
                                    )
                                );

                            @endphp


                            <tr>


                                {{-- BOOKING --}}

                                <td>

                                    <span class="booking-number">

                                        {{ $payment->booking_number ?? 'N/A' }}

                                    </span>

                                </td>



                                {{-- CUSTOMER --}}

                                <td>

                                    <div class="customer-info">

                                        <div class="customer-avatar">

                                            {{ $initial ?: 'U' }}

                                        </div>


                                        <div class="customer-details">

                                            <span class="customer-name">

                                                {{ $customerName }}

                                            </span>


                                            @if($customer)

                                                <span class="customer-email">

                                                    {{ $customer->email }}

                                                </span>

                                            @endif

                                        </div>

                                    </div>

                                </td>



                                {{-- VEHICLE --}}

                                <td>

                                    <span class="vehicle-name">

                                        {{ $vehicle->name ?? 'N/A' }}

                                    </span>

                                </td>



                                {{-- AMOUNT --}}

                                <td>

                                    <span class="payment-amount">

                                        ₹{{ number_format($payment->total_amount ?? 0, 2) }}

                                    </span>

                                </td>



                                {{-- STATUS --}}

                                <td>

                                    @php

                                        $status = strtolower(
                                            $payment->payment_status ?? 'unknown'
                                        );

                                    @endphp


                                    @if($status === 'paid')

                                        <span class="payment-status payment-paid">

                                            <i class="fa-solid fa-check"></i>

                                            Paid

                                        </span>

                                    @elseif($status === 'pending')

                                        <span class="payment-status payment-pending">

                                            <i class="fa-solid fa-clock"></i>

                                            Pending

                                        </span>

                                    @elseif($status === 'failed')

                                        <span class="payment-status payment-failed">

                                            <i class="fa-solid fa-xmark"></i>

                                            Failed

                                        </span>

                                    @elseif($status === 'refunded')

                                        <span class="payment-status payment-refunded">

                                            <i class="fa-solid fa-rotate-left"></i>

                                            Refunded

                                        </span>

                                    @else

                                        <span class="payment-status payment-default">

                                            {{ ucfirst($status) }}

                                        </span>

                                    @endif

                                </td>



                                {{-- PAID DATE --}}

                                <td>

                                    <span class="payment-date">

                                        @if($payment->paid_at)

                                            {{ \Carbon\Carbon::parse($payment->paid_at)->format('d M Y, h:i A') }}

                                        @else

                                            —

                                        @endif

                                    </span>

                                </td>



                                {{-- ACTION --}}

                                <td>

                                    <a
                                        href="{{ route('admin.payments.show', $payment->id) }}"
                                        class="payment-action"
                                        title="View Payment"
                                    >

                                        <i class="fa-solid fa-eye"></i>

                                    </a>

                                </td>


                            </tr>


                        @endforeach

                    </tbody>

                </table>

            </div>


            {{-- PAGINATION --}}

            @if($payments->hasPages())

                <div class="payment-pagination">

                    {{ $payments->links() }}

                </div>

            @endif


        @else


            {{-- EMPTY STATE --}}

            <div class="payment-empty">

                <div class="payment-empty-icon">

                    <i class="fa-solid fa-credit-card"></i>

                </div>

                <h3>
                    No payments found
                </h3>

                <p>
                    There are no payment transactions matching your search.
                </p>

            </div>


        @endif


    </div>


</div>

@endsection