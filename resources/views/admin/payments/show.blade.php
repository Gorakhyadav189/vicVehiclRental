@extends('layouts.admin')

@section('title', 'Payment Details')

@section('content')

<style>
    .payment-page {
        width: 100%;
    }

    .payment-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
    }

    .payment-header-left h1 {
        margin: 0;
        font-size: 24px;
        font-weight: 600;
        color: #222;
    }

    .payment-header-left p {
        margin: 6px 0 0;
        font-size: 12px;
        color: #888;
    }

    .back-btn {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 10px 15px;
        border: 1px solid #eee;
        border-radius: 7px;
        background: #fff;
        color: #555;
        text-decoration: none;
        font-size: 11px;
        transition: 0.3s;
    }

    .back-btn:hover {
        color: #f4512a;
        border-color: #f4512a;
    }

    /* =========================
       PAYMENT SUMMARY
    ========================= */

    .payment-summary {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 18px;
        margin-bottom: 20px;
    }

    .summary-card {
        background: #fff;
        border: 1px solid #eee;
        border-radius: 10px;
        padding: 18px;
    }

    .summary-label {
        display: block;
        color: #999;
        font-size: 10px;
        margin-bottom: 8px;
    }

    .summary-value {
        font-size: 18px;
        font-weight: 600;
        color: #222;
    }

    .summary-value.amount {
        color: #f4512a;
    }

    /* =========================
       MAIN GRID
    ========================= */

    .payment-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 20px;
    }

    .payment-card {
        background: #fff;
        border: 1px solid #eee;
        border-radius: 10px;
        padding: 20px;
        margin-bottom: 20px;
    }

    .payment-card:last-child {
        margin-bottom: 0;
    }

    .card-title {
        font-size: 14px;
        font-weight: 600;
        color: #222;
        margin: 0 0 18px;
        padding-bottom: 12px;
        border-bottom: 1px solid #eee;
    }

    /* =========================
       INFO ROW
    ========================= */

    .info-row {
        display: flex;
        justify-content: space-between;
        gap: 20px;
        padding: 11px 0;
        border-bottom: 1px solid #f3f3f3;
    }

    .info-row:last-child {
        border-bottom: none;
    }

    .info-label {
        color: #999;
        font-size: 10px;
    }

    .info-value {
        color: #333;
        font-size: 11px;
        font-weight: 500;
        text-align: right;
        word-break: break-word;
    }

    /* =========================
       STATUS
    ========================= */

    .payment-status {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 9px;
        font-weight: 600;
    }

    .status-paid {
        background: #e9f8ef;
        color: #159957;
    }

    .status-pending {
        background: #fff5dc;
        color: #d68b00;
    }

    .status-failed {
        background: #ffeaea;
        color: #d63636;
    }

    .status-refunded {
        background: #e8f2ff;
        color: #2878d4;
    }

    .status-cancelled {
        background: #f1f1f1;
        color: #777;
    }

    /* =========================
       CUSTOMER
    ========================= */

    .customer-box {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 15px;
    }

    .customer-avatar {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        background: #fff0eb;
        color: #f4512a;

        display: flex;
        align-items: center;
        justify-content: center;

        font-size: 14px;
        font-weight: 600;
    }

    .customer-name {
        font-size: 13px;
        font-weight: 600;
        color: #333;
    }

    .customer-email {
        display: block;
        margin-top: 4px;
        font-size: 10px;
        color: #999;
    }

    /* =========================
       VEHICLE
    ========================= */

    .vehicle-box {
        padding: 14px;
        border: 1px solid #eee;
        border-radius: 8px;
        background: #fafafa;
    }

    .vehicle-name {
        font-size: 12px;
        font-weight: 600;
        color: #333;
        margin-bottom: 5px;
    }

    .vehicle-info {
        font-size: 10px;
        color: #999;
    }

    /* =========================
       STRIPE IDS
    ========================= */

    .stripe-id {
        font-family: monospace;
        font-size: 9px;
        background: #f7f7f7;
        padding: 6px 8px;
        border-radius: 5px;
        color: #555;
        word-break: break-all;
        max-width: 300px;
    }

    /* =========================
       REFUND
    ========================= */

    .refund-box {
        background: #fff8f5;
        border: 1px solid #ffe2d8;
        border-radius: 8px;
        padding: 15px;
    }

    .refund-title {
        font-size: 12px;
        font-weight: 600;
        color: #333;
        margin-bottom: 10px;
    }

    /* =========================
       RESPONSIVE
    ========================= */

    @media (max-width: 1100px) {

        .payment-summary {
            grid-template-columns: repeat(2, 1fr);
        }

        .payment-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 600px) {

        .payment-header {
            align-items: flex-start;
            flex-direction: column;
            gap: 12px;
        }

        .payment-summary {
            grid-template-columns: 1fr;
        }

        .info-row {
            flex-direction: column;
            gap: 5px;
        }

        .info-value {
            text-align: left;
        }
    }
</style>


<div class="payment-page">

    {{-- =========================
         PAGE HEADER
    ========================== --}}

    <div class="payment-header">

        <div class="payment-header-left">

            <h1>
                Payment Details
            </h1>

            <p>
                View complete payment information for this booking.
            </p>

        </div>

        <a href="{{ route('admin.payments.index') }}" class="back-btn">

            <i class="fa-solid fa-arrow-left"></i>

            Back to Payments

        </a>

    </div>


    {{-- =========================
         PAYMENT SUMMARY
    ========================== --}}

    <div class="payment-summary">

        {{-- Booking Number --}}
        <div class="summary-card">

            <span class="summary-label">
                Booking Number
            </span>

            <div class="summary-value">

                {{ $booking->booking_number ?? '#' . $booking->id }}

            </div>

        </div>


        {{-- Amount --}}
        <div class="summary-card">

            <span class="summary-label">
                Total Amount
            </span>

            <div class="summary-value amount">

                ₹{{ number_format($booking->total_amount ?? 0, 2) }}

            </div>

        </div>


        {{-- Payment Status --}}
        <div class="summary-card">

            <span class="summary-label">
                Payment Status
            </span>

            @php
                $paymentStatus = strtolower($booking->payment_status ?? 'pending');
            @endphp

            @if($paymentStatus === 'paid')

                <span class="payment-status status-paid">
                    Paid
                </span>

            @elseif($paymentStatus === 'refunded')

                <span class="payment-status status-refunded">
                    Refunded
                </span>

            @elseif($paymentStatus === 'failed')

                <span class="payment-status status-failed">
                    Failed
                </span>

            @elseif($paymentStatus === 'cancelled')

                <span class="payment-status status-cancelled">
                    Cancelled
                </span>

            @else

                <span class="payment-status status-pending">
                    {{ ucfirst($paymentStatus) }}
                </span>

            @endif

        </div>


        {{-- Paid Date --}}
        <div class="summary-card">

            <span class="summary-label">
                Paid At
            </span>

            <div class="summary-value" style="font-size: 13px;">

                @if($booking->paid_at)

                    {{ \Carbon\Carbon::parse($booking->paid_at)->format('d M Y, h:i A') }}

                @else

                    <span style="color:#aaa;">
                        Not Paid
                    </span>

                @endif

            </div>

        </div>

    </div>


    {{-- =========================
         MAIN GRID
    ========================== --}}

    <div class="payment-grid">


        {{-- =========================
             LEFT COLUMN
        ========================== --}}

        <div>


            {{-- CUSTOMER INFORMATION --}}

            <div class="payment-card">

                <h3 class="card-title">
                    Customer Information
                </h3>


                @if($booking->customer)

                    @php

                        $customerName =
                            trim(
                                ($booking->customer->first_name ?? '') .
                                ' ' .
                                ($booking->customer->last_name ?? '')
                            );

                        $customerName =
                            $customerName ?: 'Customer';

                        $initial =
                            strtoupper(substr($customerName, 0, 1));

                    @endphp

                    <div class="customer-box">

                        <div class="customer-avatar">
                            {{ $initial }}
                        </div>

                        <div>

                            <div class="customer-name">
                                {{ $customerName }}
                            </div>

                            <span class="customer-email">
                                {{ $booking->customer->email ?? 'N/A' }}
                            </span>

                        </div>

                    </div>


                    <div class="info-row">

                        <span class="info-label">
                            Customer ID
                        </span>

                        <span class="info-value">
                            #{{ $booking->customer->id }}
                        </span>

                    </div>


                    <div class="info-row">

                        <span class="info-label">
                            Phone
                        </span>

                        <span class="info-value">
                            {{ $booking->customer->phone ?? 'N/A' }}
                        </span>

                    </div>

                @else

                    <p style="font-size:11px;color:#999;">
                        Customer information not available.
                    </p>

                @endif

            </div>



            {{-- BOOKING INFORMATION --}}

            <div class="payment-card">

                <h3 class="card-title">
                    Booking Information
                </h3>


                <div class="info-row">

                    <span class="info-label">
                        Booking Number
                    </span>

                    <span class="info-value">
                        {{ $booking->booking_number ?? '#' . $booking->id }}
                    </span>

                </div>


                <div class="info-row">

                    <span class="info-label">
                        Pickup Location
                    </span>

                    <span class="info-value">
                        {{ $booking->pickup_location ?? 'N/A' }}
                    </span>

                </div>


                <div class="info-row">

                    <span class="info-label">
                        Drop Location
                    </span>

                    <span class="info-value">
                        {{ $booking->drop_location ?? 'N/A' }}
                    </span>

                </div>


                <div class="info-row">

                    <span class="info-label">
                        Pickup Date
                    </span>

                    <span class="info-value">

                        @if($booking->pickup_date)

                            {{ \Carbon\Carbon::parse($booking->pickup_date)->format('d M Y') }}

                        @else
                            N/A
                        @endif

                    </span>

                </div>


                <div class="info-row">

                    <span class="info-label">
                        Drop Date
                    </span>

                    <span class="info-value">

                        @if($booking->drop_date)

                            {{ \Carbon\Carbon::parse($booking->drop_date)->format('d M Y') }}

                        @else
                            N/A
                        @endif

                    </span>

                </div>


                <div class="info-row">

                    <span class="info-label">
                        Total Days
                    </span>

                    <span class="info-value">
                        {{ $booking->total_days ?? 0 }} days
                    </span>

                </div>


                <div class="info-row">

                    <span class="info-label">
                        Price Per Day
                    </span>

                    <span class="info-value">

                        ₹{{ number_format($booking->price_per_day ?? 0, 2) }}

                    </span>

                </div>


                <div class="info-row">

                    <span class="info-label">
                        Total Amount
                    </span>

                    <span class="info-value" style="font-weight:600;color:#f4512a;">

                        ₹{{ number_format($booking->total_amount ?? 0, 2) }}

                    </span>

                </div>

            </div>



            {{-- VEHICLE INFORMATION --}}

            <div class="payment-card">

                <h3 class="card-title">
                    Vehicle Information
                </h3>


                @if($booking->vehicle)

                    <div class="vehicle-box">

                        <div class="vehicle-name">

                            {{ $booking->vehicle->name
                                ?? $booking->vehicle->vehicle_name
                                ?? 'Vehicle #' . $booking->vehicle->id }}

                        </div>

                        <div class="vehicle-info">

                            Vehicle ID:
                            #{{ $booking->vehicle->id }}

                        </div>

                    </div>

                @else

                    <p style="font-size:11px;color:#999;">
                        Vehicle information not available.
                    </p>

                @endif

            </div>

        </div>



        {{-- =========================
             RIGHT COLUMN
        ========================== --}}

        <div>


            {{-- PAYMENT INFORMATION --}}

            <div class="payment-card">

                <h3 class="card-title">
                    Payment Information
                </h3>


                <div class="info-row">

                    <span class="info-label">
                        Payment Status
                    </span>

                    <span class="info-value">

                        @if($paymentStatus === 'paid')

                            <span class="payment-status status-paid">
                                Paid
                            </span>

                        @elseif($paymentStatus === 'failed')

                            <span class="payment-status status-failed">
                                Failed
                            </span>

                        @else

                            <span class="payment-status status-pending">
                                {{ ucfirst($paymentStatus) }}
                            </span>

                        @endif

                    </span>

                </div>


                <div class="info-row">

                    <span class="info-label">
                        Paid At
                    </span>

                    <span class="info-value">

                        @if($booking->paid_at)

                            {{ \Carbon\Carbon::parse($booking->paid_at)->format('d M Y, h:i A') }}

                        @else

                            N/A

                        @endif

                    </span>

                </div>


                <div class="info-row">

                    <span class="info-label">
                        Invoice Number
                    </span>

                    <span class="info-value">

                        {{ $booking->invoice_number ?? 'Not Generated' }}

                    </span>

                </div>


                <div class="info-row">

                    <span class="info-label">
                        Invoice Generated
                    </span>

                    <span class="info-value">

                        @if($booking->invoice_generated_at)

                            {{ \Carbon\Carbon::parse($booking->invoice_generated_at)->format('d M Y, h:i A') }}

                        @else

                            Not Generated

                        @endif

                    </span>

                </div>

            </div>



            {{-- STRIPE INFORMATION --}}

            <div class="payment-card">

                <h3 class="card-title">
                    Stripe Information
                </h3>


                <div class="info-row">

                    <span class="info-label">
                        Payment Intent
                    </span>

                    <span class="info-value">

                        @if($booking->stripe_payment_intent_id)

                            <div class="stripe-id">
                                {{ $booking->stripe_payment_intent_id }}
                            </div>

                        @else

                            N/A

                        @endif

                    </span>

                </div>


                <div class="info-row">

                    <span class="info-label">
                        Session ID
                    </span>

                    <span class="info-value">

                        @if($booking->stripe_session_id)

                            <div class="stripe-id">
                                {{ $booking->stripe_session_id }}
                            </div>

                        @else

                            N/A

                        @endif

                    </span>

                </div>

            </div>



            {{-- REFUND INFORMATION --}}

            <div class="payment-card">

                <h3 class="card-title">
                    Refund Information
                </h3>


                @if($booking->stripe_refund_id || $booking->refund_amount || $booking->refunded_at)

                    <div class="refund-box">

                        <div class="refund-title">
                            Refund Details
                        </div>


                        <div class="info-row">

                            <span class="info-label">
                                Refund Amount
                            </span>

                            <span class="info-value">

                                ₹{{ number_format($booking->refund_amount ?? 0, 2) }}

                            </span>

                        </div>


                        <div class="info-row">

                            <span class="info-label">
                                Refunded At
                            </span>

                            <span class="info-value">

                                @if($booking->refunded_at)

                                    {{ \Carbon\Carbon::parse($booking->refunded_at)->format('d M Y, h:i A') }}

                                @else

                                    N/A

                                @endif

                            </span>

                        </div>


                        <div class="info-row">

                            <span class="info-label">
                                Stripe Refund ID
                            </span>

                            <span class="info-value">

                                <div class="stripe-id">

                                    {{ $booking->stripe_refund_id ?? 'N/A' }}

                                </div>

                            </span>

                        </div>

                    </div>

                @else

                    <p style="font-size:11px;color:#999;margin:0;">
                        No refund has been processed for this payment.
                    </p>

                @endif

            </div>

        </div>

    </div>

</div>

@endsection