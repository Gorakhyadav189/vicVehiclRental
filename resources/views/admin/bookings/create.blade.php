@extends('layouts.admin')

@section('title', 'Add Booking')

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
        background: #fff;
        color: #555;
        text-decoration: none;
        font-size: 10px;
    }

    .back-btn:hover {
        border-color: #f4512a;
        color: #f4512a;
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
        background: #fff;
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

    .help-text {
        color: #999;
        font-size: 8px;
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

    .price-item span {
        display: block;
    }

    .price-label {
        color: #999;
        font-size: 9px;
        margin-bottom: 5px;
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
        background: #fff;
        color: #555;
        text-decoration: none;
        font-size: 10px;
    }

    .submit-btn {
        padding: 11px 22px;
        border: none;
        border-radius: 6px;
        background: #f4512a;
        color: #fff;
        font-size: 10px;
        cursor: pointer;
    }

    .submit-btn:hover {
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
                Add Booking
            </h1>

            <p>
                Create a new vehicle rental booking.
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
            action="{{ route('admin.bookings.store') }}"
            method="POST"
        >

            @csrf


            <!-- CUSTOMER & VEHICLE -->

            <div class="form-section">

                <h3>
                    Customer & Vehicle
                </h3>

                <div class="form-grid">


                    <!-- CUSTOMER -->

                    <div class="form-group">

                        <label>
                            Customer <span class="required">*</span>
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
                                    {{ old('user_id') == $customer->id ? 'selected' : '' }}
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
                            Vehicle <span class="required">*</span>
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
                                    {{ old('vehicle_id') == $vehicle->id ? 'selected' : '' }}
                                >

                                    {{ $vehicle->name }}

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


                    <!-- PICKUP LOCATION -->

                    <div class="form-group">

                        <label>
                            Pickup Location
                            <span class="required">*</span>
                        </label>

                        <input
                            type="text"
                            name="pickup_location"
                            value="{{ old('pickup_location') }}"
                            placeholder="Enter pickup location"
                            required
                        >

                        @error('pickup_location')

                            <span class="error">
                                {{ $message }}
                            </span>

                        @enderror

                    </div>


                    <!-- DROP LOCATION -->

                    <div class="form-group">

                        <label>
                            Drop Location
                        </label>

                        <input
                            type="text"
                            name="drop_location"
                            value="{{ old('drop_location') }}"
                            placeholder="Enter drop location"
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
                            value="{{ old('pickup_date') }}"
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
                            value="{{ old('drop_date') }}"
                            required
                        >

                        @error('drop_date')

                            <span class="error">
                                {{ $message }}
                            </span>

                        @enderror

                    </div>

                </div>


                <!-- PRICE PREVIEW -->

                <div class="price-preview">

                    <div class="price-item">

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


                    <div class="price-item">

                        <span class="price-label">
                            Total Days
                        </span>

                        <span
                            class="price-value"
                            id="totalDaysDisplay"
                        >
                            0
                        </span>

                    </div>


                    <div class="price-item">

                        <span class="price-label">
                            Total Amount
                        </span>

                        <span
                            class="price-value"
                            id="totalAmountDisplay"
                        >
                            ₹0.00
                        </span>

                    </div>

                </div>


                <!-- HIDDEN CALCULATED VALUES -->

                <input
                    type="hidden"
                    name="price_per_day"
                    id="price_per_day"
                    value="{{ old('price_per_day', 0) }}"
                >

                <input
                    type="hidden"
                    name="total_days"
                    id="total_days"
                    value="{{ old('total_days', 1) }}"
                >

                <input
                    type="hidden"
                    name="total_amount"
                    id="total_amount"
                    value="{{ old('total_amount', 0) }}"
                >

            </div>


            <!-- PAYMENT & STATUS -->

            <div class="form-section">

                <h3>
                    Payment & Booking Status
                </h3>

                <div class="form-grid">


                    <!-- PAYMENT STATUS -->

                    <div class="form-group">

                        <label>
                            Payment Status
                            <span class="required">*</span>
                        </label>

                        <select
                            name="payment_status"
                            required
                        >

                            <option value="pending"
                                {{ old('payment_status', 'pending') == 'pending' ? 'selected' : '' }}>
                                Pending
                            </option>

                            <option value="paid"
                                {{ old('payment_status') == 'paid' ? 'selected' : '' }}>
                                Paid
                            </option>

                            <option value="partial"
                                {{ old('payment_status') == 'partial' ? 'selected' : '' }}>
                                Partial
                            </option>

                            <option value="refunded"
                                {{ old('payment_status') == 'refunded' ? 'selected' : '' }}>
                                Refunded
                            </option>

                        </select>

                        @error('payment_status')

                            <span class="error">
                                {{ $message }}
                            </span>

                        @enderror

                    </div>


                    <!-- BOOKING STATUS -->

                    <div class="form-group">

                        <label>
                            Booking Status
                            <span class="required">*</span>
                        </label>

                        <select
                            name="status"
                            required
                        >

                            <option value="pending"
                                {{ old('status', 'pending') == 'pending' ? 'selected' : '' }}>
                                Pending
                            </option>

                            <option value="confirmed"
                                {{ old('status') == 'confirmed' ? 'selected' : '' }}>
                                Confirmed
                            </option>

                            <option value="active"
                                {{ old('status') == 'active' ? 'selected' : '' }}>
                                Active
                            </option>

                            <option value="completed"
                                {{ old('status') == 'completed' ? 'selected' : '' }}>
                                Completed
                            </option>

                            <option value="cancelled"
                                {{ old('status') == 'cancelled' ? 'selected' : '' }}>
                                Cancelled
                            </option>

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
                            placeholder="Enter any additional notes..."
                        >{{ old('notes') }}</textarea>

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
                    class="submit-btn"
                >

                    <i class="fa-solid fa-calendar-plus"></i>

                    Create Booking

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

        /*
        |--------------------------------------------------------------------------
        | GET VEHICLE PRICE
        |--------------------------------------------------------------------------
        */

        const selectedOption =
            vehicleSelect.options[
                vehicleSelect.selectedIndex
            ];

        let price =
            parseFloat(
                selectedOption?.dataset.price
            ) || 0;


        /*
        |--------------------------------------------------------------------------
        | CALCULATE DAYS
        |--------------------------------------------------------------------------
        */

        let days = 0;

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


            /*
            | Same-day rental = 1 day
            */

            if (days <= 0) {

                days = 1;

            }

        }


        /*
        |--------------------------------------------------------------------------
        | TOTAL
        |--------------------------------------------------------------------------
        */

        const total =
            price * days;


        /*
        |--------------------------------------------------------------------------
        | DISPLAY
        |--------------------------------------------------------------------------
        */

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


        /*
        |--------------------------------------------------------------------------
        | HIDDEN INPUTS
        |--------------------------------------------------------------------------
        */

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


    /*
    |--------------------------------------------------------------------------
    | DROP DATE VALIDATION
    |--------------------------------------------------------------------------
    */

    pickupDate.addEventListener(
        'change',
        function()
        {

            dropDate.min =
                pickupDate.value;

            calculateBooking();

        }
    );


    /*
    |--------------------------------------------------------------------------
    | INITIAL CALCULATION
    |--------------------------------------------------------------------------
    */

    calculateBooking();

</script>

@endsection