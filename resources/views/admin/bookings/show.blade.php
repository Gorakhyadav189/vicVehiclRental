@extends('layouts.admin')

@section('title', 'Booking Details')

@section('content')

<style>

    .booking-page {
        max-width: 1150px;
    }

    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
    }

    .page-header h1 {
        margin: 0;
        font-size: 24px;
        color: #222;
    }

    .page-header p {
        margin: 5px 0 0;
        color: #888;
        font-size: 12px;
    }

    .header-actions {
        display: flex;
        gap: 8px;
    }

    .btn {
        padding: 10px 16px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 10px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .btn-back {
        background: white;
        border: 1px solid #ddd;
        color: #555;
    }

    .btn-edit {
        background: #f4512a;
        color: white;
    }

    .booking-number {
        color: #f4512a;
        font-weight: 600;
    }

    .main-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 20px;
    }

    .card {
        background: white;
        border: 1px solid #eee;
        border-radius: 10px;
        padding: 22px;
        margin-bottom: 20px;
    }

    .card-title {
        font-size: 14px;
        color: #222;
        font-weight: 600;
        margin: 0 0 20px;
        padding-bottom: 12px;
        border-bottom: 1px solid #eee;
    }

    .details-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
    }

    .detail-label {
        color: #999;
        font-size: 9px;
        margin-bottom: 5px;
        text-transform: uppercase;
    }

    .detail-value {
        color: #333;
        font-size: 11px;
        font-weight: 500;
    }

    .customer-box {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .customer-avatar {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        background: #fff0eb;
        color: #f4512a;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
    }

    .customer-name {
        font-size: 12px;
        font-weight: 600;
        color: #222;
    }

    .customer-email {
        color: #999;
        font-size: 9px;
        margin-top: 4px;
    }

    .vehicle-box {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .vehicle-image {
        width: 110px;
        height: 75px;
        object-fit: cover;
        border-radius: 7px;
    }

    .vehicle-placeholder {
        width: 110px;
        height: 75px;
        border-radius: 7px;
        background: #fff0eb;
        color: #f4512a;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 25px;
    }

    .vehicle-name {
        font-size: 13px;
        font-weight: 600;
        color: #222;
    }

    .vehicle-number {
        font-size: 9px;
        color: #999;
        margin-top: 5px;
    }

    .status {
        display: inline-block;
        padding: 7px 12px;
        border-radius: 20px;
        font-size: 9px;
        text-transform: capitalize;
    }

    .status.pending {
        background: #fff6df;
        color: #c78b00;
    }

    .status.confirmed {
        background: #e9f5ff;
        color: #147ac2;
    }

    .status.active {
        background: #eee9ff;
        color: #6941c6;
    }

    .status.completed {
        background: #e8f8ef;
        color: #159447;
    }

    .status.cancelled {
        background: #fff0f0;
        color: #d93636;
    }

    .payment {
        display: inline-block;
        padding: 7px 12px;
        border-radius: 20px;
        font-size: 9px;
        text-transform: capitalize;
    }

    .payment.paid {
        background: #e8f8ef;
        color: #159447;
    }

    .payment.pending {
        background: #fff6df;
        color: #c78b00;
    }

    .payment.partial {
        background: #e9f5ff;
        color: #147ac2;
    }

    .payment.refunded {
        background: #f1f1f1;
        color: #777;
    }

    .amount-card {
        background: #fff7f4;
        border: 1px solid #ffe1d8;
        border-radius: 8px;
        padding: 20px;
    }

    .amount-label {
        color: #999;
        font-size: 9px;
        margin-bottom: 8px;
    }

    .amount {
        color: #f4512a;
        font-size: 25px;
        font-weight: 600;
    }

    .price-row {
        display: flex;
        justify-content: space-between;
        padding: 10px 0;
        border-bottom: 1px solid #eee;
        font-size: 10px;
    }

    .price-row:last-child {
        border-bottom: none;
    }

    .price-row span:first-child {
        color: #888;
    }

    .price-row span:last-child {
        color: #333;
        font-weight: 500;
    }

    .total-row {
        display: flex;
        justify-content: space-between;
        padding-top: 15px;
        margin-top: 5px;
        border-top: 1px solid #ddd;
        font-size: 12px;
        font-weight: 600;
    }

    .total-row span:last-child {
        color: #f4512a;
    }

    .location-box {
        background: #fafafa;
        border-radius: 7px;
        padding: 14px;
        margin-bottom: 10px;
    }

    .location-label {
        font-size: 8px;
        color: #999;
        margin-bottom: 5px;
    }

    .location-value {
        font-size: 10px;
        color: #333;
    }

    .notes {
        background: #fafafa;
        border-radius: 7px;
        padding: 15px;
        color: #666;
        font-size: 10px;
        line-height: 1.6;
    }

    @media(max-width: 800px) {

        .main-grid {
            grid-template-columns: 1fr;
        }

        .details-grid {
            grid-template-columns: 1fr;
        }

        .page-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 15px;
        }

    }

</style>


<div class="booking-page">


    <!-- HEADER -->

    <div class="page-header">

        <div>

            <h1>
                Booking Details
            </h1>

            <p>
                Booking
                <span class="booking-number">
                    {{ $booking->booking_number }}
                </span>
            </p>

        </div>


        <div class="header-actions">

            <a
                href="{{ route('admin.bookings.index') }}"
                class="btn btn-back"
            >

                <i class="fa-solid fa-arrow-left"></i>

                Back

            </a>


            <a
                href="{{ route('admin.bookings.edit', $booking->id) }}"
                class="btn btn-edit"
            >

                <i class="fa-solid fa-pen"></i>

                Edit Booking

            </a>

        </div>

    </div>



    <div class="main-grid">


        <!-- LEFT SIDE -->

        <div>


            <!-- CUSTOMER -->

            <div class="card">

                <h3 class="card-title">
                    Customer Information
                </h3>


                <div class="customer-box">

                    <div class="customer-avatar">

                        {{ strtoupper(
                            substr(
                                $booking->customer->first_name ?? 'U',
                                0,
                                1
                            )
                        ) }}

                    </div>


                    <div>

                        <div class="customer-name">

                            {{ $booking->customer->first_name ?? '' }}
                            {{ $booking->customer->last_name ?? '' }}

                        </div>

                        <div class="customer-email">

                            {{ $booking->customer->email ?? 'N/A' }}

                        </div>

                    </div>

                </div>

            </div>



            <!-- VEHICLE -->

            <div class="card">

                <h3 class="card-title">
                    Vehicle Information
                </h3>


                <div class="vehicle-box">


                    @if(
                        $booking->vehicle &&
                        $booking->vehicle->image
                    )

                        <img
                            src="{{ asset('images/vehicles/' . $booking->vehicle->image) }}"
                            class="vehicle-image"
                            alt="Vehicle"
                        >

                    @else

                        <div class="vehicle-placeholder">

                            <i class="fa-solid fa-car"></i>

                        </div>

                    @endif


                    <div>

                        <div class="vehicle-name">

                            {{ $booking->vehicle->vehicle_name ?? 'N/A' }}

                        </div>

                        <div class="vehicle-number">

                            {{ $booking->vehicle->vehicle_number ?? 'N/A' }}

                        </div>

                        @if($booking->vehicle)

                            <div
                                style="
                                font-size:9px;
                                color:#999;
                                margin-top:5px;
                                "
                            >

                                {{ $booking->vehicle->brand ?? '' }}

                                {{ $booking->vehicle->model ?? '' }}

                            </div>

                        @endif

                    </div>

                </div>

            </div>



            <!-- RENTAL DETAILS -->

            <div class="card">

                <h3 class="card-title">
                    Rental Details
                </h3>


                <div class="details-grid">


                    <div>

                        <div class="detail-label">
                            Pickup Date
                        </div>

                        <div class="detail-value">

                            {{ \Carbon\Carbon::parse($booking->pickup_date)->format('d M Y') }}

                        </div>

                    </div>


                    <div>

                        <div class="detail-label">
                            Drop Date
                        </div>

                        <div class="detail-value">

                            {{ \Carbon\Carbon::parse($booking->drop_date)->format('d M Y') }}

                        </div>

                    </div>


                    <div>

                        <div class="detail-label">
                            Total Days
                        </div>

                        <div class="detail-value">

                            {{ $booking->total_days }}

                            {{ $booking->total_days == 1 ? 'Day' : 'Days' }}

                        </div>

                    </div>


                    <div>

                        <div class="detail-label">
                            Price Per Day
                        </div>

                        <div class="detail-value">

                            ₹{{ number_format($booking->price_per_day, 2) }}

                        </div>

                    </div>

                </div>

            </div>



            <!-- LOCATION -->

            <div class="card">

                <h3 class="card-title">
                    Pickup & Drop Location
                </h3>


                <div class="location-box">

                    <div class="location-label">
                        PICKUP LOCATION
                    </div>

                    <div class="location-value">

                        <i class="fa-solid fa-location-dot"
                           style="color:#f4512a;margin-right:5px;">
                        </i>

                        {{ $booking->pickup_location }}

                    </div>

                </div>


                <div class="location-box">

                    <div class="location-label">
                        DROP LOCATION
                    </div>

                    <div class="location-value">

                        <i class="fa-solid fa-location-dot"
                           style="color:#f4512a;margin-right:5px;">
                        </i>

                        {{ $booking->drop_location ?? 'Same as pickup location' }}

                    </div>

                </div>

            </div>



            <!-- NOTES -->

            @if($booking->notes)

                <div class="card">

                    <h3 class="card-title">
                        Notes
                    </h3>

                    <div class="notes">

                        {{ $booking->notes }}

                    </div>

                </div>

            @endif


        </div>



        <!-- RIGHT SIDE -->

        <div>


            <!-- STATUS -->

            <div class="card">

                <h3 class="card-title">
                    Booking Status
                </h3>


                <div style="margin-bottom:18px;">

                    <div class="detail-label">
                        BOOKING STATUS
                    </div>

                    <span
                        class="status {{ strtolower($booking->status) }}"
                    >

                        {{ ucfirst($booking->status) }}

                    </span>

                </div>


                <div>

                    <div class="detail-label">
                        PAYMENT STATUS
                    </div>

                    <span
                        class="payment {{ strtolower($booking->payment_status) }}"
                    >

                        {{ ucfirst($booking->payment_status) }}

                    </span>

                </div>

            </div>



            <!-- PRICE -->

            <div class="card">

                <h3 class="card-title">
                    Payment Summary
                </h3>


                <div class="price-row">

                    <span>
                        Price Per Day
                    </span>

                    <span>

                        ₹{{ number_format(
                            $booking->price_per_day,
                            2
                        ) }}

                    </span>

                </div>


                <div class="price-row">

                    <span>
                        Rental Days
                    </span>

                    <span>

                        {{ $booking->total_days }}

                    </span>

                </div>


                <div class="total-row">

                    <span>
                        Subtotal
                    </span>

                    <span>

                        ₹{{ number_format(
                            $booking->total_amount + $booking->discount_amount,
                            2
                        ) }}

                    </span>

                </div>

                @if($booking->coupon_code)
                    <div class="price-row">
                        <span>Coupon Code</span>
                        <span>{{ $booking->coupon_code }}</span>
                    </div>
                @endif

                @if($booking->discount_amount > 0)
                    <div class="price-row">
                        <span>Discount</span>
                        <span>-₹{{ number_format($booking->discount_amount, 2) }}</span>
                    </div>
                @endif

                <div class="total-row">
                    <span>Total Amount</span>
                    <span>₹{{ number_format($booking->total_amount, 2) }}</span>
                </div>

            </div>



            <!-- BOOKING INFO -->

            <div class="card">

                <h3 class="card-title">
                    Booking Information
                </h3>


                <div class="price-row">

                    <span>
                        Booking ID
                    </span>

                    <span>
                        #{{ $booking->id }}
                    </span>

                </div>


                <div class="price-row">

                    <span>
                        Booking Number
                    </span>

                    <span class="booking-number">

                        {{ $booking->booking_number }}

                    </span>

                </div>


                <div class="price-row">

                    <span>
                        Created
                    </span>

                    <span>

                        {{ $booking->created_at->format('d M Y') }}

                    </span>

                </div>


                <div class="price-row">

                    <span>
                        Last Updated
                    </span>

                    <span>

                        {{ $booking->updated_at->format('d M Y') }}

                    </span>

                </div>

            </div>


        </div>


    </div>

</div>

@endsection