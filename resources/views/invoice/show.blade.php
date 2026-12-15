@include('components.header')

<style>

.invoice-page {
    background: #f5f7fa;
    padding: 60px 20px;
    min-height: 700px;
}

.invoice-container {
    max-width: 950px;
    margin: auto;
}

.invoice-card {
    background: #fff;
    border-radius: 18px;
    padding: 40px;
    box-shadow: 0 10px 35px rgba(0,0,0,.08);
}

.invoice-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    border-bottom: 1px solid #eee;
    padding-bottom: 30px;
    margin-bottom: 30px;
}

.invoice-title h1 {
    margin: 0 0 8px;
    font-size: 36px;
    color: #172033;
}

.invoice-title p {
    margin: 0;
    color: #777;
}

.invoice-meta {
    text-align: right;
}

.invoice-meta strong {
    display: block;
    font-size: 18px;
    color: #172033;
    margin-bottom: 8px;
}

.invoice-meta span {
    color: #777;
    font-size: 14px;
}

.customer-box {
    background: #f8f9fa;
    padding: 20px;
    border-radius: 12px;
    margin-bottom: 30px;
}

.customer-box h3 {
    margin: 0 0 12px;
    color: #172033;
}

.customer-box p {
    margin: 5px 0;
    color: #555;
}

.invoice-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

.invoice-table th,
.invoice-table td {
    padding: 15px;
    border-bottom: 1px solid #eee;
    text-align: left;
}

.invoice-table th {
    background: #f8f9fa;
    color: #555;
}

.invoice-table td {
    color: #333;
}

.invoice-total {
    margin-top: 25px;
    display: flex;
    justify-content: flex-end;
}

.total-box {
    width: 320px;
}

.total-row {
    display: flex;
    justify-content: space-between;
    padding: 10px 0;
    color: #555;
}

.total-row.final {
    border-top: 2px solid #eee;
    margin-top: 8px;
    padding-top: 18px;
    font-size: 22px;
    font-weight: 700;
    color: #f4512a;
}

.paid-badge {
    display: inline-block;
    margin-top: 20px;
    padding: 8px 18px;
    border-radius: 20px;
    background: #e8f8ef;
    color: #16834b;
    font-weight: 600;
}

.invoice-actions {
    margin-top: 35px;
    display: flex;
    justify-content: flex-end;
    gap: 12px;
}

.invoice-btn {
    text-decoration: none;
    padding: 13px 25px;
    border-radius: 25px;
    font-weight: 600;
    border: none;
    cursor: pointer;
}

.back-btn {
    background: #f1f1f1;
    color: #333;
}

.print-btn {
    background: #f4512a;
    color: #fff;
}

@media(max-width: 700px) {

    .invoice-card {
        padding: 25px;
    }

    .invoice-header {
        flex-direction: column;
        gap: 20px;
    }

    .invoice-meta {
        text-align: left;
    }

    .invoice-table {
        font-size: 13px;
    }

    .invoice-actions {
        flex-direction: column;
    }

    .invoice-btn {
        text-align: center;
        width: 100%;
    }
}

@media print {

    .invoice-page {
        padding: 0;
        background: #fff;
    }

    .invoice-card {
        box-shadow: none;
    }

    .invoice-actions,
    header,
    footer {
        display: none !important;
    }

}

</style>


<div class="invoice-page">

    <div class="invoice-container">

        <div class="invoice-card">

            <!-- HEADER -->

            <div class="invoice-header">

                <div class="invoice-title">

                    <h1>
                        INVOICE
                    </h1>

                    <p>
                        Vehicle Rental Invoice
                    </p>

                </div>

                <div class="invoice-meta">

                    <strong>
                        {{ $booking->invoice_number }}
                    </strong>

                    <span>
                        Date:
                        {{ $booking->invoice_generated_at?->format('d M Y') }}
                    </span>

                </div>

            </div>


            <!-- CUSTOMER -->

            <div class="customer-box">

                <h3>
                    Customer Details
                </h3>

                <p>
                    <strong>Name:</strong>
                    {{ $booking->customer->first_name ?? '' }}
                    {{ $booking->customer->last_name ?? '' }}
                </p>

                <p>
                    <strong>Email:</strong>
                    {{ $booking->customer->email ?? 'N/A' }}
                </p>

                <p>
                    <strong>Phone:</strong>
                    {{ $booking->customer->phone ?? 'N/A' }}
                </p>

            </div>


            <!-- BOOKING -->

            <table class="invoice-table">

                <thead>

                    <tr>

                        <th>
                            Vehicle
                        </th>

                        <th>
                            Booking
                        </th>

                        <th>
                            Rental Period
                        </th>

                        <th>
                            Days
                        </th>

                        <th>
                            Amount
                        </th>

                    </tr>

                </thead>

                <tbody>

                    <tr>

                        <td>
                            {{ $booking->vehicle->vehicle_name }}
                        </td>

                        <td>
                            {{ $booking->booking_number }}
                        </td>

                        <td>
                            {{ $booking->pickup_date->format('d M Y') }}
                            -
                            {{ $booking->drop_date->format('d M Y') }}
                        </td>

                        <td>
                            {{ $booking->total_days }}
                        </td>

                        <td>
                            ₹{{ number_format($booking->total_amount + $booking->discount_amount, 2) }}
                        </td>

                    </tr>

                </tbody>

            </table>


            <!-- TOTAL -->

            <div class="invoice-total">

                <div class="total-box">

                    <div class="total-row">

                        <span>
                            Price / Day
                        </span>

                        <strong>
                            ₹{{ number_format($booking->price_per_day, 2) }}
                        </strong>

                    </div>

                    <div class="total-row">

                        <span>
                            Rental Days
                        </span>

                        <strong>
                            {{ $booking->total_days }}
                        </strong>

                    </div>

                    <div class="total-row">
                        <span>Subtotal</span>
                        <strong>₹{{ number_format($booking->total_amount + $booking->discount_amount, 2) }}</strong>
                    </div>

                    @if($booking->coupon_code)
                        <div class="total-row">
                            <span>Coupon ({{ $booking->coupon_code }})</span>
                            <strong>-₹{{ number_format($booking->discount_amount, 2) }}</strong>
                        </div>
                    @endif

                    <div class="total-row final">

                        <span>
                            Total Paid
                        </span>

                        <strong>
                            ₹{{ number_format($booking->total_amount, 2) }}
                        </strong>

                    </div>

                </div>

            </div>


            <div class="paid-badge">

                ✓ Payment Paid

            </div>


            <!-- ACTIONS -->

            <div class="invoice-actions">

                <a
                    href="{{ route('booking.summary', $booking->id) }}"
                    class="invoice-btn back-btn"
                >
                    Back to Booking
                </a>

                <button
                    onclick="window.print()"
                    class="invoice-btn print-btn"
                >
                    Print Invoice
                </button>

            </div>

        </div>

    </div>

</div>


@include('components.footer')