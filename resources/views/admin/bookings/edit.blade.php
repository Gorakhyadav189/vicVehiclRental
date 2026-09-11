@extends('layouts.admin')

@section('title', 'Edit Booking')

@section('content')

<style>

    .booking-page {
        max-width: 1100px;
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

    .back-btn {
        padding: 10px 16px;
        border: 1px solid #ddd;
        border-radius: 6px;
        background: white;
        color: #555;
        text-decoration: none;
        font-size: 10px;
    }

    .form-card {
        background: #fff;
        border: 1px solid #eee;
        border-radius: 10px;
        padding: 25px;
    }

    .form-section {
        margin-bottom: 30px;
    }

    .form-section h3 {
        margin: 0 0 18px;
        padding-bottom: 12px;
        border-bottom: 1px solid #eee;
        font-size: 14px;
        color: #222;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 18px;
    }

    .form-group {
        display: flex;
        flex-direction: column;
    }

    .form-group.full {
        grid-column: 1 / -1;
    }

    .form-group label {
        font-size: 10px;
        color: #555;
        margin-bottom: 7px;
        font-weight: 500;
    }

    .form-group input,
    .form-group select,
    .form-group textarea {
        width: 100%;
        box-sizing: border-box;
        padding: 11px 12px;
        border: 1px solid #e3e3e3;
        border-radius: 6px;
        outline: none;
        background: white;
        font-family: inherit;
        font-size: 10px;
        color: #333;
    }

    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
        border-color: #f4512a;
    }

    .form-group textarea {
        min-height: 100px;
        resize: vertical;
    }

    .required {
        color: #f4512a;
    }

    .error {
        color: #e74c3c;
        font-size: 9px;
        margin-top: 5px;
    }

    .price-preview {
        margin-top: 20px;
        padding: 18px;
        background: #fff7f4;
        border: 1px solid #ffe1d8;
        border-radius: 8px;
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 15px;
    }

    .price-label {
        color: #999;
        font-size: 9px;
        margin-bottom: 5px;
        display: block;
    }

    .price-value {
        color: #222;
        font-size: 15px;
        font-weight: 600;
    }

    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        padding-top: 20px;
        border-top: 1px solid #eee;
    }

    .cancel-btn {
        padding: 11px 20px;
        border-radius: 6px;
        border: 1px solid #ddd;
        background: white;
        color: #555;
        text-decoration: none;
        font-size: 10px;
    }

    .update-btn {
        padding: 11px 22px;
        border: none;
        border-radius: 6px;
        background: #f4512a;
        color: white;
        font-size: 10px;
        cursor: pointer;
    }

    .update-btn:hover {
        background: #d93f1d;
    }

    @media(max-width: 700px) {

        .form-grid {
            grid-template-columns: 1fr;
        }

        .form-group.full {
            grid-column: auto;
        }

        .price-preview {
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
                Edit Booking
            </h1>

            <p>
                Update booking
                <strong>
                    {{ $booking->booking_number }}
                </strong>
            </p>

        </div>

        <a
            href="{{ route('admin.bookings.index') }}"
            class="back-btn"
        >

            <i class="fa-solid fa-arrow-left"></i>

            Back to Bookings

        </a>

    </div>


    <!-- FORM -->

    <div class="form-card">

        <form
            action="{{ route('admin.bookings.update', $booking->id) }}"
            method="POST"
        >

            @csrf

            @method('PUT')


            <!-- CUSTOMER & VEHICLE -->

            <div class="form-section">

                <h3>
                    Customer & Vehicle
                </h3>

                <div class="form-grid">


                    <!-- CUSTOMER -->

                    <div class="form-group">

                        <label>
                            Customer
                            <span class="required">*</span>
                        </label>

                        <select
                            name="user_id"
                            required
                        >

                            <option value="">
                                Select Customer
                            </option>

                            @foreach($customers as $customer)

                                <option
                                    value="{{ $customer->id }}"
                                    {{ old('user_id', $booking->user_id) == $customer->id ? 'selected' : '' }}
                                >

                                    {{ $customer->first_name }}
                                    {{ $customer->last_name }}

                                    -
                                    {{ $customer->email }}

                                </option>

                            @endforeach

                        </select>

                        @error('user_id')

                            <span class="error">
                                {{ $message }}
                            </span>

                        @enderror

                    </div>


                    <!-- VEHICLE -->

                    <div class="form-group">

                        <label>
                            Vehicle
                            <span class="required">*</span>
                        </label>

                        <select
                            name="vehicle_id"
                            id="vehicle_id"
                            required
                        >

                            <option value="">
                                Select Vehicle
                            </option>

                            @foreach($vehicles as $vehicle)

                                <option
                                    value="{{ $vehicle->id }}"
                                    data-price="{{ $vehicle->price_per_day }}"
                                    {{ old('vehicle_id', $booking->vehicle_id) == $vehicle->id ? 'selected' : '' }}
                                >

                                    {{ $vehicle->vehicle_name }}
                                    -
                                    {{ $vehicle->vehicle_number }}

                                </option>

                            @endforeach

                        </select>

                        @error('vehicle_id')

                            <span class="error">
                                {{ $message }}
                            </span>

                        @enderror

                    </div>

                </div>

            </div>


            <!-- RENTAL DETAILS -->

            <div class="form-section">

                <h3>
                    Rental Details
                </h3>

                <div class="form-grid">


                    <!-- PICKUP -->

                    <div class="form-group">

                        <label>
                            Pickup Location
                            <span class="required">*</span>
                        </label>

                        <input
                            type="text"
                            name="pickup_location"
                            value="{{ old('pickup_location', $booking->pickup_location) }}"
                            required
                        >

                        @error('pickup_location')

                            <span class="error">
                                {{ $message }}
                            </span>

                        @enderror

                    </div>


                    <!-- DROP -->

                    <div class="form-group">

                        <label>
                            Drop Location
                        </label>

                        <input
                            type="text"
                            name="drop_location"
                            value="{{ old('drop_location', $booking->drop_location) }}"
                        >

                        @error('drop_location')

                            <span class="error">
                                {{ $message }}
                            </span>

                        @enderror

                    </div>


                    <!-- PICKUP DATE -->

                    <div class="form-group">

                        <label>
                            Pickup Date
                            <span class="required">*</span>
                        </label>

                        <input
                            type="date"
                            name="pickup_date"
                            id="pickup_date"
                            value="{{ old('pickup_date', \Carbon\Carbon::parse($booking->pickup_date)->format('Y-m-d')) }}"
                            required
                        >

                        @error('pickup_date')

                            <span class="error">
                                {{ $message }}
                            </span>

                        @enderror

                    </div>


                    <!-- DROP DATE -->

                    <div class="form-group">

                        <label>
                            Drop Date
                            <span class="required">*</span>
                        </label>

                        <input
                            type="date"
                            name="drop_date"
                            id="drop_date"
                            value="{{ old('drop_date', \Carbon\Carbon::parse($booking->drop_date)->format('Y-m-d')) }}"
                            required
                        >

                        @error('drop_date')

                            <span class="error">
                                {{ $message }}
                            </span>

                        @enderror

                    </div>

                </div>


                <!-- PRICE -->

                <div class="price-preview">

                    <div>

                        <span class="price-label">
                            Price Per Day
                        </span>

                        <span
                            class="price-value"
                            id="pricePerDay"
                        >
                            ₹0.00
                        </span>

                    </div>


                    <div>

                        <span class="price-label">
                            Total Days
                        </span>

                        <span
                            class="price-value"
                            id="totalDaysDisplay"
                        >
                            {{ $booking->total_days }}
                        </span>

                    </div>


                    <div>

                        <span class="price-label">
                            Total Amount
                        </span>

                        <span
                            class="price-value"
                            id="totalAmountDisplay"
                        >
                            ₹{{ number_format($booking->total_amount, 2) }}
                        </span>

                    </div>

                </div>


                <input
                    type="hidden"
                    name="price_per_day"
                    id="price_per_day"
                    value="{{ old('price_per_day', $booking->price_per_day) }}"
                >

                <input
                    type="hidden"
                    name="total_days"
                    id="total_days"
                    value="{{ old('total_days', $booking->total_days) }}"
                >

                <input
                    type="hidden"
                    name="total_amount"
                    id="total_amount"
                    value="{{ old('total_amount', $booking->total_amount) }}"
                >

            </div>


            <!-- STATUS -->

            <div class="form-section">

                <h3>
                    Payment & Booking Status
                </h3>

                <div class="form-grid">


                    <!-- PAYMENT -->

                    <div class="form-group">

                        <label>
                            Payment Status
                            <span class="required">*</span>
                        </label>

                        <select
                            name="payment_status"
                            required
                        >

                            @foreach([
                                'pending' => 'Pending',
                                'paid' => 'Paid',
                                'partial' => 'Partial',
                                'refunded' => 'Refunded'
                            ] as $value => $label)

                                <option
                                    value="{{ $value }}"
                                    {{ old('payment_status', $booking->payment_status) == $value ? 'selected' : '' }}
                                >

                                    {{ $label }}

                                </option>

                            @endforeach

                        </select>

                        @error('payment_status')

                            <span class="error">
                                {{ $message }}
                            </span>

                        @enderror

                    </div>


                    <!-- STATUS -->

                    <div class="form-group">

                        <label>
                            Booking Status
                            <span class="required">*</span>
                        </label>

                        <select
                            name="status"
                            required
                        >

                            @foreach([
                                'pending' => 'Pending',
                                'confirmed' => 'Confirmed',
                                'active' => 'Active',
                                'completed' => 'Completed',
                                'cancelled' => 'Cancelled'
                            ] as $value => $label)

                                <option
                                    value="{{ $value }}"
                                    {{ old('status', $booking->status) == $value ? 'selected' : '' }}
                                >

                                    {{ $label }}

                                </option>

                            @endforeach

                        </select>

                        @error('status')

                            <span class="error">
                                {{ $message }}
                            </span>

                        @enderror

                    </div>


                    <!-- NOTES -->

                    <div class="form-group full">

                        <label>
                            Notes
                        </label>

                        <textarea
                            name="notes"
                            placeholder="Enter notes..."
                        >{{ old('notes', $booking->notes) }}</textarea>

                        @error('notes')

                            <span class="error">
                                {{ $message }}
                            </span>

                        @enderror

                    </div>

                </div>

            </div>


            <!-- ACTIONS -->

            <div class="form-actions">

                <a
                    href="{{ route('admin.bookings.index') }}"
                    class="cancel-btn"
                >
                    Cancel
                </a>

                <button
                    type="submit"
                    class="update-btn"
                >

                    <i class="fa-solid fa-save"></i>

                    Update Booking

                </button>

            </div>

        </form>

    </div>

</div>


<script>

    const vehicleSelect =
        document.getElementById('vehicle_id');

    const pickupDate =
        document.getElementById('pickup_date');

    const dropDate =
        document.getElementById('drop_date');

    const priceDisplay =
        document.getElementById('pricePerDay');

    const daysDisplay =
        document.getElementById('totalDaysDisplay');

    const amountDisplay =
        document.getElementById('totalAmountDisplay');

    const priceInput =
        document.getElementById('price_per_day');

    const daysInput =
        document.getElementById('total_days');

    const amountInput =
        document.getElementById('total_amount');


    function calculateBooking()
    {

        const selectedOption =
            vehicleSelect.options[
                vehicleSelect.selectedIndex
            ];

        const price =
            parseFloat(
                selectedOption?.dataset.price
            ) || 0;


        let days = 1;


        if (
            pickupDate.value &&
            dropDate.value
        ) {

            const start =
                new Date(pickupDate.value);

            const end =
                new Date(dropDate.value);

            const difference =
                end.getTime() -
                start.getTime();

            days =
                Math.ceil(
                    difference /
                    (1000 * 60 * 60 * 24)
                );

            if (days < 1) {
                days = 1;
            }

        }


        const total =
            price * days;


        priceDisplay.innerText =
            '₹' + price.toLocaleString(
                'en-IN',
                {
                    minimumFractionDigits: 2
                }
            );

        daysDisplay.innerText =
            days;

        amountDisplay.innerText =
            '₹' + total.toLocaleString(
                'en-IN',
                {
                    minimumFractionDigits: 2
                }
            );


        priceInput.value =
            price.toFixed(2);

        daysInput.value =
            days;

        amountInput.value =
            total.toFixed(2);

    }


    vehicleSelect.addEventListener(
        'change',
        calculateBooking
    );

    pickupDate.addEventListener(
        'change',
        calculateBooking
    );

    dropDate.addEventListener(
        'change',
        calculateBooking
    );


    pickupDate.addEventListener(
        'change',
        function() {

            dropDate.min =
                pickupDate.value;

        }
    );


    calculateBooking();

</script>

@endsection