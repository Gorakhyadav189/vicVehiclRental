@include('components.header')

<style>
    .rental-history-page {
        background: #f6f8fc;
        min-height: calc(100vh - 70px);
        padding: 55px 0 80px;
    }

    .history-header {
        margin-bottom: 30px;
    }

    .history-header h1 {
        margin: 0;
        color: #172033;
        font-size: 32px;
        font-weight: 700;
    }

    .history-header p {
        margin: 8px 0 0;
        color: #7b8497;
        font-size: 15px;
    }

    /* Alerts */
    .history-alert {
        border: none;
        border-radius: 12px;
        padding: 14px 18px;
        margin-bottom: 25px;
        font-size: 14px;
    }

    /* Booking Card */
    .booking-history-card {
        background: #fff;
        border: 1px solid #e7ebf2;
        border-radius: 18px;
        padding: 25px;
        margin-bottom: 20px;
        box-shadow: 0 8px 25px rgba(15, 23, 42, 0.05);
        transition: all 0.2s ease;
    }

    .booking-history-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 30px rgba(15, 23, 42, 0.08);
    }

    /* Top */
    .booking-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding-bottom: 18px;
        border-bottom: 1px solid #edf0f5;
    }

    .booking-number {
        color: #172033;
        font-size: 17px;
        font-weight: 700;
        margin: 0;
    }

    .booking-number span {
        color: #4f46e5;
    }

    /* Status */
    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 12px;
        border-radius: 30px;
        font-size: 12px;
        font-weight: 700;
        text-transform: capitalize;
    }

    .status-pending {
        background: #fff7ed;
        color: #c2410c;
    }

    .status-confirmed {
        background: #ecfdf5;
        color: #047857;
    }

    .status-active {
        background: #eff6ff;
        color: #1d4ed8;
    }

    .status-completed {
        background: #f3f4f6;
        color: #374151;
    }

    .status-cancelled {
        background: #fef2f2;
        color: #dc2626;
    }

    /* Booking Info */
    .booking-info-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 15px;
        padding: 22px 0;
    }

    .booking-info-item {
        background: #f8f9fc;
        border-radius: 12px;
        padding: 15px;
    }

    .booking-info-item .label {
        display: block;
        color: #8a93a5;
        font-size: 12px;
        margin-bottom: 6px;
    }

    .booking-info-item .value {
        color: #172033;
        font-size: 14px;
        font-weight: 600;
    }

    .booking-info-item .value.price {
        color: #4f46e5;
        font-size: 16px;
    }

    /* Vehicle */
    .vehicle-name {
        margin-top: 18px;
        color: #172033;
        font-size: 15px;
        font-weight: 600;
    }

    .vehicle-name i {
        color: #f4512a;
        margin-right: 7px;
    }

    /* Actions */
    .booking-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        padding-top: 18px;
        border-top: 1px solid #edf0f5;
    }

    .btn-view {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;

        min-height: 42px;
        padding: 0 17px;

        border-radius: 9px;
        background: #4f46e5;
        color: #fff;
        text-decoration: none;

        font-size: 13px;
        font-weight: 600;

        transition: 0.2s;
    }

    .btn-view:hover {
        background: #4338ca;
        color: #fff;
    }

    .btn-cancel {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;

        min-height: 42px;
        padding: 0 17px;

        border-radius: 9px;

        background: #fff;
        color: #dc2626;

        border: 1px solid #fecaca;

        font-size: 13px;
        font-weight: 600;

        cursor: pointer;
        transition: 0.2s;
    }

    .btn-cancel:hover {
        background: #fef2f2;
        border-color: #fca5a5;
    }

    .btn-disabled {
        color: #9ca3af;
        background: #f9fafb;
        border: 1px solid #e5e7eb;
        cursor: not-allowed;
    }

    /* Empty */
    .empty-history {
        background: #fff;
        border: 1px solid #e7ebf2;
        border-radius: 18px;
        padding: 55px 25px;
        text-align: center;
        box-shadow: 0 8px 25px rgba(15, 23, 42, 0.05);
    }

    .empty-history i {
        font-size: 45px;
        color: #c7ccd6;
        margin-bottom: 15px;
    }

    .empty-history h3 {
        margin: 0 0 8px;
        color: #172033;
        font-size: 20px;
    }

    .empty-history p {
        margin: 0;
        color: #8a93a5;
        font-size: 14px;
    }

    /* Pagination */
    .history-pagination {
        margin-top: 30px;
    }

    /* Responsive */
    @media (max-width: 900px) {

        .booking-info-grid {
            grid-template-columns: repeat(2, 1fr);
        }

    }

    @media (max-width: 600px) {

        .rental-history-page {
            padding: 30px 0 50px;
        }

        .history-header h1 {
            font-size: 27px;
        }

        .booking-history-card {
            padding: 18px;
        }

        .booking-top {
            align-items: flex-start;
            flex-direction: column;
        }

        .booking-info-grid {
            grid-template-columns: 1fr;
        }

        .booking-actions {
            flex-direction: column;
            align-items: stretch;
        }

        .btn-view,
        .btn-cancel {
            width: 100%;
        }

    }
</style>


<div class="rental-history-page">

    <div class="container">

        {{-- Header --}}
        <div class="history-header">

            <h1>
                <i class="fas fa-history me-2"></i>
                Rental History
            </h1>

            <p>
                View and manage all your vehicle bookings.
            </p>

        </div>


        {{-- Success Message --}}
        @if(session('success'))

            <div class="alert alert-success history-alert">

                <i class="fas fa-check-circle me-2"></i>

                {{ session('success') }}

            </div>

        @endif


        {{-- Error Message --}}
        @if(session('error'))

            <div class="alert alert-danger history-alert">

                <i class="fas fa-exclamation-circle me-2"></i>

                {{ session('error') }}

            </div>

        @endif


        {{-- Booking List --}}
        @forelse($bookings as $booking)

            <div class="booking-history-card">

                {{-- Top --}}
                <div class="booking-top">

                    <h5 class="booking-number">

                        Booking #

                        <span>
                            {{ $booking->booking_number }}
                        </span>

                    </h5>


                    {{-- Status --}}
                    @php
                        $statusClass = match($booking->status) {
                            'pending' => 'status-pending',
                            'confirmed' => 'status-confirmed',
                            'active' => 'status-active',
                            'completed' => 'status-completed',
                            'cancelled' => 'status-cancelled',
                            default => 'status-pending',
                        };
                    @endphp

                    <span class="status-badge {{ $statusClass }}">

                        @if($booking->status === 'confirmed')

                            <i class="fas fa-check-circle"></i>

                        @elseif($booking->status === 'cancelled')

                            <i class="fas fa-times-circle"></i>

                        @elseif($booking->status === 'completed')

                            <i class="fas fa-flag-checkered"></i>

                        @else

                            <i class="fas fa-clock"></i>

                        @endif

                        {{ ucfirst($booking->status) }}

                    </span>

                </div>


                {{-- Vehicle --}}
                <div class="vehicle-name">

                    <i class="fas fa-car"></i>

                    Vehicle:

                    {{ $booking->vehicle->vehicle_name ?? 'Vehicle' }}

                </div>


                {{-- Booking Information --}}
                <div class="booking-info-grid">

                    <div class="booking-info-item">

                        <span class="label">
                            Pickup Date
                        </span>

                        <span class="value">

                            {{ $booking->pickup_date->format('d M Y') }}

                        </span>

                    </div>


                    <div class="booking-info-item">

                        <span class="label">
                            Return Date
                        </span>

                        <span class="value">

                            {{ $booking->drop_date->format('d M Y') }}

                        </span>

                    </div>


                    <div class="booking-info-item">

                        <span class="label">
                            Rental Days
                        </span>

                        <span class="value">

                            {{ $booking->total_days }}

                            {{ $booking->total_days == 1 ? 'Day' : 'Days' }}

                        </span>

                    </div>


                    <div class="booking-info-item">

                        <span class="label">
                            Total Amount
                        </span>

                        <span class="value price">

                            ₹{{ number_format($booking->total_amount, 2) }}

                        </span>

                    </div>

                </div>


                {{-- Actions --}}
                <div class="booking-actions">

                    {{-- View Booking --}}
                    <a
                        href="{{ route('booking.summary', $booking->id) }}"
                        class="btn-view"
                    >

                        <i class="fas fa-eye"></i>

                        View Booking

                    </a>


                    {{-- Cancel Booking --}}
                    @if(in_array($booking->status, ['pending', 'confirmed']))

                        <form
                            action="{{ route('booking.cancel', $booking->id) }}"
                            method="POST"
                            onsubmit="return confirm('Are you sure you want to cancel this booking?');"
                            style="margin: 0;"
                        >

                            @csrf

                            @method('PATCH')

                            <button
                                type="submit"
                                class="btn-cancel"
                            >

                                <i class="fas fa-times-circle"></i>

                                Cancel Booking

                            </button>

                        </form>

                    @else

                        <span class="btn-cancel btn-disabled">

                            <i class="fas fa-ban"></i>

                            Cannot Cancel

                        </span>

                    @endif

                </div>

            </div>

        @empty

            <div class="empty-history">

                <i class="fas fa-car"></i>

                <h3>
                    No Rental History
                </h3>

                <p>
                    You haven't made any vehicle bookings yet.
                </p>

            </div>

        @endforelse


        {{-- Pagination --}}
        @if($bookings->hasPages())

            <div class="history-pagination">

                {{ $bookings->links() }}

            </div>

        @endif

    </div>

</div>


@include('components.footer')