@include('components.header')

<style>
    /* =========================================================
       PAYMENT HISTORY PAGE
    ========================================================= */

    .payment-history-page {
        min-height: 100vh;
        background: #f5f7fb;
        padding: 40px 20px 60px;
    }

    .payment-history-container {
        max-width: 1200px;
        margin: 0 auto;
    }

    /* =========================================================
       HEADER
    ========================================================= */

    .payment-page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        margin-bottom: 30px;
    }

    .payment-page-title {
        margin: 0;
        color: #172033;
        font-size: 30px;
        font-weight: 700;
        line-height: 1.2;
    }

    .payment-page-subtitle {
        margin: 8px 0 0;
        color: #6b7280;
        font-size: 15px;
    }

    .back-history-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 11px 18px;
        border: 1px solid #dfe3eb;
        border-radius: 10px;
        background: #ffffff;
        color: #374151;
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
        transition: all 0.2s ease;
    }

    .back-history-btn:hover {
        background: #172033;
        border-color: #172033;
        color: #ffffff;
    }

    /* =========================================================
       SUMMARY CARDS
    ========================================================= */

    .payment-summary-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        margin-bottom: 28px;
    }

    .payment-summary-card {
        position: relative;
        overflow: hidden;
        background: #ffffff;
        border: 1px solid #e8ebf1;
        border-radius: 16px;
        padding: 22px;
        box-shadow: 0 4px 16px rgba(20, 30, 50, 0.04);
    }

    .payment-summary-card::after {
        content: "";
        position: absolute;
        width: 80px;
        height: 80px;
        right: -25px;
        top: -25px;
        border-radius: 50%;
        background: #f1f5ff;
    }

    .summary-label {
        position: relative;
        z-index: 1;
        display: block;
        margin-bottom: 8px;
        color: #6b7280;
        font-size: 13px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.4px;
    }

    .summary-value {
        position: relative;
        z-index: 1;
        display: block;
        color: #172033;
        font-size: 26px;
        font-weight: 700;
    }

    /* =========================================================
       MAIN CARD
    ========================================================= */

    .payment-card {
        background: #ffffff;
        border: 1px solid #e8ebf1;
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 5px 20px rgba(20, 30, 50, 0.05);
    }

    .payment-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        padding: 22px 24px;
        border-bottom: 1px solid #edf0f4;
    }

    .payment-card-title {
        margin: 0;
        color: #172033;
        font-size: 19px;
        font-weight: 700;
    }

    .payment-card-count {
        padding: 6px 10px;
        border-radius: 20px;
        background: #f1f5ff;
        color: #3157c7;
        font-size: 12px;
        font-weight: 700;
    }

    /* =========================================================
       TABLE
    ========================================================= */

    .payment-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .payment-table {
        width: 100%;
        min-width: 900px;
        border-collapse: collapse;
    }

    .payment-table thead {
        background: #f8f9fc;
    }

    .payment-table th {
        padding: 15px 20px;
        border-bottom: 1px solid #e9edf3;
        color: #6b7280;
        font-size: 12px;
        font-weight: 700;
        text-align: left;
        text-transform: uppercase;
        letter-spacing: 0.35px;
        white-space: nowrap;
    }

    .payment-table td {
        padding: 18px 20px;
        border-bottom: 1px solid #edf0f4;
        color: #374151;
        font-size: 14px;
        vertical-align: middle;
    }

    .payment-table tbody tr {
        transition: background 0.2s ease;
    }

    .payment-table tbody tr:hover {
        background: #fafbfe;
    }

    .payment-table tbody tr:last-child td {
        border-bottom: none;
    }

    /* =========================================================
       BOOKING
    ========================================================= */

    .booking-number {
        display: block;
        color: #172033;
        font-size: 14px;
        font-weight: 700;
    }

    .booking-label {
        display: block;
        margin-top: 4px;
        color: #9ca3af;
        font-size: 12px;
    }

    /* =========================================================
       VEHICLE
    ========================================================= */

    .vehicle-info {
        display: flex;
        align-items: center;
        gap: 11px;
    }

    .vehicle-icon {
        display: flex;
        justify-content: center;
        align-items: center;
        width: 40px;
        height: 40px;
        flex: 0 0 40px;
        border-radius: 10px;
        background: #f1f5ff;
        color: #3157c7;
        font-size: 18px;
    }

    .vehicle-name {
        color: #172033;
        font-size: 14px;
        font-weight: 600;
    }

    .vehicle-rental {
        margin-top: 3px;
        color: #9ca3af;
        font-size: 12px;
    }

    /* =========================================================
       AMOUNT
    ========================================================= */

    .payment-amount {
        color: #172033;
        font-size: 15px;
        font-weight: 700;
        white-space: nowrap;
    }

    /* =========================================================
       PAYMENT ID
    ========================================================= */

    .payment-id {
        display: inline-block;
        max-width: 170px;
        overflow: hidden;
        color: #6b7280;
        font-family: monospace;
        font-size: 12px;
        text-overflow: ellipsis;
        white-space: nowrap;
        vertical-align: middle;
    }

    /* =========================================================
       STATUS
    ========================================================= */

    .payment-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    .payment-status::before {
        content: "";
        width: 6px;
        height: 6px;
        border-radius: 50%;
    }

    .status-paid {
        background: #ecfdf3;
        color: #15803d;
    }

    .status-paid::before {
        background: #22c55e;
    }

    .status-refunded {
        background: #fff7ed;
        color: #c2410c;
    }

    .status-refunded::before {
        background: #f97316;
    }

    .status-partial {
        background: #eff6ff;
        color: #2563eb;
    }

    .status-partial::before {
        background: #3b82f6;
    }

    .status-pending {
        background: #fefce8;
        color: #a16207;
    }

    .status-pending::before {
        background: #eab308;
    }

    /* =========================================================
       DATE
    ========================================================= */

    .payment-date {
        color: #374151;
        font-size: 13px;
        white-space: nowrap;
    }

    .payment-time {
        display: block;
        margin-top: 3px;
        color: #9ca3af;
        font-size: 12px;
    }

    /* =========================================================
       ACTIONS
    ========================================================= */

    .payment-action-btn {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        padding: 8px 12px;
        border: 1px solid #dfe3eb;
        border-radius: 8px;
        background: #ffffff;
        color: #374151;
        text-decoration: none;
        font-size: 12px;
        font-weight: 600;
        transition: all 0.2s ease;
        white-space: nowrap;
    }

    .payment-action-btn:hover {
        border-color: #3157c7;
        background: #3157c7;
        color: #ffffff;
    }

    /* =========================================================
       EMPTY STATE
    ========================================================= */

    .payment-empty {
        padding: 70px 25px;
        text-align: center;
    }

    .payment-empty-icon {
        display: flex;
        justify-content: center;
        align-items: center;
        width: 70px;
        height: 70px;
        margin: 0 auto 18px;
        border-radius: 50%;
        background: #f1f5ff;
        color: #3157c7;
        font-size: 28px;
    }

    .payment-empty-title {
        margin: 0 0 8px;
        color: #172033;
        font-size: 20px;
        font-weight: 700;
    }

    .payment-empty-text {
        max-width: 450px;
        margin: 0 auto 22px;
        color: #6b7280;
        font-size: 14px;
        line-height: 1.6;
    }

    .browse-vehicles-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 11px 20px;
        border-radius: 9px;
        background: #172033;
        color: #ffffff;
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
        transition: all 0.2s ease;
    }

    .browse-vehicles-btn:hover {
        background: #3157c7;
        color: #ffffff;
    }

    /* =========================================================
       PAGINATION
    ========================================================= */

    .payment-pagination {
        padding: 20px 24px;
        border-top: 1px solid #edf0f4;
    }

    .payment-pagination nav {
        display: flex;
        justify-content: center;
    }

    /* =========================================================
       RESPONSIVE
    ========================================================= */

    @media (max-width: 900px) {

        .payment-summary-grid {
            grid-template-columns: 1fr;
        }

        .payment-page-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .back-history-btn {
            width: 100%;
            justify-content: center;
        }
    }

    @media (max-width: 600px) {

        .payment-history-page {
            padding: 25px 14px 40px;
        }

        .payment-page-title {
            font-size: 24px;
        }

        .payment-page-subtitle {
            font-size: 14px;
        }

        .payment-summary-card {
            padding: 18px;
        }

        .summary-value {
            font-size: 23px;
        }

        .payment-card-header {
            padding: 18px;
        }

        .payment-card-title {
            font-size: 17px;
        }

        .payment-pagination {
            padding: 18px;
        }
    }
</style>


<div class="payment-history-page">

    <div class="payment-history-container">

        {{-- =====================================================
             PAGE HEADER
        ====================================================== --}}

        <div class="payment-page-header">

            <div>

                <h1 class="payment-page-title">
                    Payment History
                </h1>

                <p class="payment-page-subtitle">
                    View and track all your rental payments in one place.
                </p>

            </div>


            <a
                href="{{ route('rental.history') }}"
                class="back-history-btn"
            >
                ← Rental History
            </a>

        </div>


        {{-- =====================================================
             SUMMARY
        ====================================================== --}}

        @php

            $totalPayments = $payments->total();

            $totalAmount = $payments->sum('total_amount');

            $refundedAmount = $payments->sum(function ($payment) {

                return $payment->refund_amount ?? 0;

            });

        @endphp


        <div class="payment-summary-grid">

            <div class="payment-summary-card">

                <span class="summary-label">
                    Total Payments
                </span>

                <span class="summary-value">
                    {{ $totalPayments }}
                </span>

            </div>


            <div class="payment-summary-card">

                <span class="summary-label">
                    Payment Amount
                </span>

                <span class="summary-value">
                    ₹{{ number_format($totalAmount, 2) }}
                </span>

            </div>


            <div class="payment-summary-card">

                <span class="summary-label">
                    Refunded Amount
                </span>

                <span class="summary-value">
                    ₹{{ number_format($refundedAmount, 2) }}
                </span>

            </div>

        </div>


        {{-- =====================================================
             PAYMENT TABLE
        ====================================================== --}}

        <div class="payment-card">

            <div class="payment-card-header">

                <h2 class="payment-card-title">
                    Recent Payments
                </h2>

                <span class="payment-card-count">
                    {{ $payments->total() }}
                    {{ $payments->total() == 1 ? 'Payment' : 'Payments' }}
                </span>

            </div>


            @if($payments->count())

                <div class="payment-table-wrapper">

                    <table class="payment-table">

                        <thead>

                            <tr>

                                <th>
                                    Booking
                                </th>

                                <th>
                                    Vehicle
                                </th>

                                <th>
                                    Amount
                                </th>

                                <th>
                                    Payment ID
                                </th>

                                <th>
                                    Status
                                </th>

                                <th>
                                    Paid On
                                </th>

                                <th>
                                    Action
                                </th>

                            </tr>

                        </thead>


                        <tbody>

                            @foreach($payments as $payment)

                                <tr>

                                    {{-- Booking --}}

                                    <td>

                                        <span class="booking-number">
                                            {{ $payment->booking_number }}
                                        </span>

                                        <span class="booking-label">
                                            Booking #{{ $payment->id }}
                                        </span>

                                    </td>


                                    {{-- Vehicle --}}

                                    <td>

                                        <div class="vehicle-info">

                                            <div class="vehicle-icon">
                                                🚗
                                            </div>

                                            <div>

                                                <div class="vehicle-name">
                                                    {{ $payment->vehicle->vehicle_name ?? 'Vehicle' }}
                                                </div>

                                                <div class="vehicle-rental">

                                                    {{ $payment->total_days }}

                                                    {{ $payment->total_days == 1 ? 'day' : 'days' }}

                                                    rental

                                                </div>

                                            </div>

                                        </div>

                                    </td>


                                    {{-- Amount --}}

                                    <td>

                                        <span class="payment-amount">
                                            ₹{{ number_format($payment->total_amount, 2) }}
                                        </span>

                                    </td>


                                    {{-- Stripe Payment ID --}}

                                    <td>

                                        @if($payment->stripe_payment_intent_id)

                                            <span
                                                class="payment-id"
                                                title="{{ $payment->stripe_payment_intent_id }}"
                                            >
                                                {{ $payment->stripe_payment_intent_id }}
                                            </span>

                                        @else

                                            <span class="payment-id">
                                                N/A
                                            </span>

                                        @endif

                                    </td>


                                    {{-- Status --}}

                                    <td>

                                        @if($payment->payment_status === 'paid')

                                            <span class="payment-status status-paid">
                                                Paid
                                            </span>

                                        @elseif($payment->payment_status === 'refunded')

                                            <span class="payment-status status-refunded">
                                                Refunded
                                            </span>

                                        @elseif($payment->payment_status === 'partially_refunded')

                                            <span class="payment-status status-partial">
                                                Partially Refunded
                                            </span>

                                        @elseif($payment->payment_status === 'pending')

                                            <span class="payment-status status-pending">
                                                Pending
                                            </span>

                                        @else

                                            <span class="payment-status status-pending">
                                                {{ ucfirst($payment->payment_status) }}
                                            </span>

                                        @endif

                                    </td>


                                    {{-- Paid Date --}}

                                    <td>

                                        @if($payment->paid_at)

                                            <span class="payment-date">

                                                {{ $payment->paid_at->format('d M Y') }}

                                                <span class="payment-time">

                                                    {{ $payment->paid_at->format('h:i A') }}

                                                </span>

                                            </span>

                                        @else

                                            <span class="payment-date">
                                                —
                                            </span>

                                        @endif

                                    </td>


                                    {{-- Action --}}

                                    <td>

                                        <a
                                            href="{{ route('booking.summary', $payment->id) }}"
                                            class="payment-action-btn"
                                        >
                                            View
                                        </a>

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>


                {{-- =================================================
                     PAGINATION
                ================================================== --}}

                @if($payments->hasPages())

                    <div class="payment-pagination">

                        {{ $payments->links() }}

                    </div>

                @endif


            @else

                {{-- =================================================
                     EMPTY STATE
                ================================================== --}}

                <div class="payment-empty">

                    <div class="payment-empty-icon">
                        💳
                    </div>

                    <h3 class="payment-empty-title">
                        No Payment History
                    </h3>

                    <p class="payment-empty-text">
                        You don't have any successful rental payments yet.
                        Once you complete a vehicle rental payment,
                        it will appear here.
                    </p>

                    <a
                        href="{{ url('/') }}"
                        class="browse-vehicles-btn"
                    >
                        Browse Vehicles
                    </a>

                </div>

            @endif

        </div>

    </div>

</div>

@include('components.footer')