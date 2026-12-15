@include('components.header')

<style>
    .booking-summary-page {
        background: #f8f9fa;
        padding: 60px 7%;
        min-height: 650px;
    }

    .booking-summary-container {
        max-width: 1100px;
        margin: 0 auto;
    }

    .summary-title {
        text-align: center;
        margin-bottom: 40px;
    }

    .summary-title h1 {
        font-size: 38px;
        font-weight: 700;
        color: #111827;
        margin-bottom: 10px;
    }

    .summary-title p {
        color: #777;
        font-size: 16px;
    }

    .booking-summary-card {
        background: #fff;
        border-radius: 20px;
        padding: 35px;
        box-shadow: 0 10px 35px rgba(0, 0, 0, 0.08);
    }

    .summary-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 1px solid #eee;
        padding-bottom: 25px;
        margin-bottom: 30px;
    }

    .vehicle-title h2 {
        font-size: 28px;
        margin: 0 0 8px;
        color: #111827;
    }

    .booking-number {
        color: #777;
        font-size: 14px;
    }

    /* STATUS */

    .status-badge {
        padding: 10px 18px;
        border-radius: 30px;
        font-weight: 600;
        font-size: 14px;
    }

    .status-confirmed {
        background: #e8f8ef;
        color: #15803d;
    }

    .status-pending {
        background: #fff7df;
        color: #a16207;
    }
.refund-btn {
    padding: 14px 28px;
    border-radius: 30px;
    border: 1px solid #dc3545;
    background: #fff;
    color: #dc3545;
    font-weight: 600;
    cursor: pointer;
    transition: 0.3s;
}

.refund-btn:hover {
    background: #dc3545;
    color: #fff;
}
    .status-cancelled {
        background: #feecec;
        color: #dc2626;
    }

    /* PAYMENT */

    .payment-status-box {
        margin-bottom: 30px;
        padding: 20px 22px;
        border-radius: 15px;
        border: 1px solid #e5e7eb;
    }

    .payment-status-box.paid {
        background: #ecfdf5;
        border-color: #bbf7d0;
    }

    .payment-status-box.pending {
        background: #fffbeb;
        border-color: #fde68a;
    }

    .payment-status-title {
        font-size: 17px;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .payment-status-box.paid .payment-status-title {
        color: #15803d;
    }

    .payment-status-box.pending .payment-status-title {
        color: #a16207;
    }

    .payment-status-text {
        color: #666;
        font-size: 14px;
        margin: 0;
    }

    /* GRID */

    .summary-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
    }

    .summary-item {
        background: #f8f9fa;
        border-radius: 12px;
        padding: 18px 20px;
    }

    .summary-item span {
        display: block;
        color: #888;
        font-size: 14px;
        margin-bottom: 7px;
    }

    .summary-item strong {
        color: #222;
        font-size: 16px;
        word-break: break-word;
    }

    /* PRICE */

    .price-section {
        margin-top: 30px;
        padding: 25px;
        background: #fff5f1;
        border-radius: 15px;
    }

    .price-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 0;
        color: #555;
    }

    .price-row.total {
        border-top: 1px solid #f0d8d0;
        margin-top: 10px;
        padding-top: 20px;
    }

    .price-row.total span {
        font-size: 20px;
        font-weight: 700;
        color: #222;
    }

    .price-row.total strong {
        font-size: 28px;
        color: #ff4b27;
    }

    /* ACTIONS */

    .summary-actions {
        display: flex;
        justify-content: flex-end;
        gap: 15px;
        margin-top: 30px;
        flex-wrap: wrap;
    }

    .back-btn,
    .payment-btn {
        text-decoration: none;
        padding: 14px 28px;
        border-radius: 30px;
        font-weight: 600;
        transition: 0.3s;
        display: inline-block;
    }

    .back-btn {
        border: 1px solid #ddd;
        color: #333;
        background: #fff;
    }

    .back-btn:hover {
        background: #f5f5f5;
    }

    .payment-btn {
        background: #ff4b27;
        color: #fff;
        border: none;
        cursor: pointer;
    }

    .payment-btn:hover {
        background: #e83d1d;
        transform: translateY(-2px);
    }

    /* PAYMENT DETAILS */

    .payment-details {
        margin-top: 30px;
        padding-top: 30px;
        border-top: 1px solid #eee;
    }

    .payment-details h3 {
        margin-bottom: 20px;
        font-size: 21px;
        color: #111827;
    }

    .payment-detail-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 15px;
    }

    .payment-detail {
        padding: 15px;
        background: #f8f9fa;
        border-radius: 10px;
    }

    .payment-detail span {
        display: block;
        color: #888;
        font-size: 13px;
        margin-bottom: 6px;
    }

    .payment-detail strong {
        font-size: 14px;
        color: #222;
        word-break: break-all;
    }

    /* RESPONSIVE */

    @media (max-width: 768px) {

        .booking-summary-page {
            padding: 40px 20px;
        }

        .summary-top {
            flex-direction: column;
            align-items: flex-start;
            gap: 15px;
        }

        .summary-grid,
        .payment-detail-grid {
            grid-template-columns: 1fr;
        }

        .summary-actions {
            flex-direction: column;
        }

        .back-btn,
        .payment-btn {
            text-align: center;
            width: 100%;
        }

        .summary-title h1 {
            font-size: 30px;
        }

        .booking-summary-card {
            padding: 22px;
        }
    }
</style>


<div class="booking-summary-page">

    <div class="booking-summary-container">


        {{-- TITLE --}}

        <div class="summary-title">

            <h1>
                Booking Summary
            </h1>

            <p>
                Review your rental and payment details.
            </p>

        </div>


        {{-- SUCCESS MESSAGE --}}

        @if(session('success'))

            <div
                style="
                    background:#ecfdf5;
                    color:#15803d;
                    padding:15px 20px;
                    border-radius:10px;
                    margin-bottom:20px;
                "
            >
                {{ session('success') }}
            </div>

        @endif


        {{-- ERROR MESSAGE --}}

        @if(session('error'))

            <div
                style="
                    background:#fef2f2;
                    color:#dc2626;
                    padding:15px 20px;
                    border-radius:10px;
                    margin-bottom:20px;
                "
            >
                {{ session('error') }}
            </div>

        @endif


        {{-- SUMMARY CARD --}}

        <div class="booking-summary-card">


            {{-- TOP --}}

            <div class="summary-top">

                <div class="vehicle-title">

                    <h2>
                        {{ $booking->vehicle->vehicle_name ?? 'Vehicle' }}
                    </h2>

                    <div class="booking-number">

                        Booking Number:

                        <strong>
                            {{ $booking->booking_number }}
                        </strong>

                    </div>

                </div>


                {{-- BOOKING STATUS --}}

                <div
                    class="status-badge
                    @if($booking->status === 'confirmed')
                        status-confirmed
                    @elseif($booking->status === 'cancelled')
                        status-cancelled
                    @else
                        status-pending
                    @endif"
                >

                    {{ ucfirst($booking->status) }}

                </div>

            </div>


            {{-- PAYMENT STATUS --}}

            @if($booking->payment_status === 'paid')

                <div class="payment-status-box paid">

                    <div class="payment-status-title">

                        ✓ Payment Successful

                    </div>

                    <p class="payment-status-text">

                        Your payment has been successfully verified.
                        Your booking is confirmed.

                    </p>

                </div>

            @else

                <div class="payment-status-box pending">

                    <div class="payment-status-title">

                        ⚠ Payment Pending

                    </div>

                    <p class="payment-status-text">

                        Your booking has been created but payment is
                        still pending.

                    </p>

                </div>

            @endif


            {{-- BOOKING DETAILS --}}

            <div class="summary-grid">


                <div class="summary-item">

                    <span>
                        Pickup Location
                    </span>

                    <strong>
                        {{ $booking->pickup_location }}
                    </strong>

                </div>


                <div class="summary-item">

                    <span>
                        Return Location
                    </span>

                    <strong>
                        {{ $booking->drop_location }}
                    </strong>

                </div>


                <div class="summary-item">

                    <span>
                        Pickup Date
                    </span>

                    <strong>
                        {{ $booking->pickup_date->format('d M Y') }}
                    </strong>

                </div>


                <div class="summary-item">

                    <span>
                        Return Date
                    </span>

                    <strong>
                        {{ $booking->drop_date->format('d M Y') }}
                    </strong>

                </div>


                <div class="summary-item">

                    <span>
                        Price Per Day
                    </span>

                    <strong>
                        ₹{{ number_format($booking->price_per_day, 2) }}
                    </strong>

                </div>


                <div class="summary-item">

                    <span>
                        Rental Days
                    </span>

                    <strong>
                        {{ $booking->total_days }} Days
                    </strong>

                </div>


                <div class="summary-item">

                    <span>
                        Payment Status
                    </span>

                    <strong>

                        @if($booking->payment_status === 'paid')

                            ✓ Paid

                        @else

                            {{ ucfirst($booking->payment_status) }}

                        @endif

                    </strong>

                </div>


                <div class="summary-item">

                    <span>
                        Vehicle Number
                    </span>

                    <strong>
                        {{ $booking->vehicle->vehicle_number ?? 'N/A' }}
                    </strong>

                </div>

            </div>


            {{-- PRICE --}}

            <div class="price-section">

                <div class="price-row">

                    <span>
                        Price / Day
                    </span>

                    <strong>
                        ₹{{ number_format($booking->price_per_day, 2) }}
                    </strong>

                </div>


                <div class="price-row">

                    <span>
                        Rental Days
                    </span>

                    <strong>
                        {{ $booking->total_days }}
                    </strong>

                </div>


                <div class="price-row total">

                    <span>
                        Subtotal
                    </span>

                    <strong>
                        ₹{{ number_format($booking->total_amount + $booking->discount_amount, 2) }}
                    </strong>

                </div>

                @if($booking->coupon_code)
                    <div class="price-row">
                        <span>Coupon applied</span>
                        <strong>{{ $booking->coupon_code }}</strong>
                    </div>
                @endif

                @if($booking->discount_amount > 0)
                    <div class="price-row">
                        <span>Discount</span>
                        <strong>-₹{{ number_format($booking->discount_amount, 2) }}</strong>
                    </div>
                @endif

                <div class="price-row total">
                    <span>Total Amount</span>
                    <strong>₹{{ number_format($booking->total_amount, 2) }}</strong>
                </div>

            </div>


            {{-- PAYMENT DETAILS --}}

            @if($booking->payment_status === 'paid')

                <div class="payment-details">

                    <h3>
                        Payment Details
                    </h3>


                    <div class="payment-detail-grid">


                        <div class="payment-detail">

                            <span>
                                Payment Status
                            </span>

                            <strong style="color:#15803d;">
                                ✓ Paid
                            </strong>

                        </div>


                        <div class="payment-detail">

                            <span>
                                Paid On
                            </span>

                            <strong>

                                @if($booking->paid_at)

                                    {{ $booking->paid_at->format('d M Y, h:i A') }}

                                @else

                                    N/A

                                @endif

                            </strong>

                        </div>


                        <div class="payment-detail">

                            <span>
                                Payment Intent ID
                            </span>

                            <strong>
                                {{ $booking->stripe_payment_intent_id ?? 'N/A' }}
                            </strong>

                        </div>


                        <div class="payment-detail">

                            <span>
                                Stripe Session ID
                            </span>

                            <strong>
                                {{ $booking->stripe_session_id ?? 'N/A' }}
                            </strong>

                        </div>


                    </div>

                </div>

            @endif


            {{-- ACTIONS --}}

            <div class="summary-actions">


                <a
                    href="{{ url('/cars/' . $booking->vehicle_id) }}"
                    class="back-btn"
                >
                    ← Back to Vehicle
                </a>


                @if($booking->payment_status !== 'paid'
                    && $booking->status !== 'cancelled')

                    <a
                        href="{{ route('payment.checkout', $booking->id) }}"
                        class="payment-btn"
                    >
                        Proceed to Payment →
                    </a>

                @else

                    @if($booking->payment_status === 'paid')

                        <span
                            style="
                                background:#e8f8ef;
                                color:#15803d;
                                padding:14px 28px;
                                border-radius:30px;
                                font-weight:600;
                            "
                        >
                            ✓ Payment Completed
                        </span>

                    @endif

                @endif

                @if(
                    $booking->payment_status === 'paid' &&
                    $booking->stripe_payment_intent_id !== null &&
                    $booking->stripe_refund_id === null &&
                    $booking->status !== 'cancelled'
                )

                            
                <form action="{{ route('booking.refund', $booking->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to request a refund?');">

                                @csrf

                                <button
                                    type="submit"
                                    class="refund-btn"
                                >
                                    Request Refund
                                </button>

                            </form>

                        @endif


            </div>


        </div>

    </div>

</div>


@include('components.footer')