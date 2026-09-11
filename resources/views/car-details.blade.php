@include('components.header')

<style>
    * {
        box-sizing: border-box;
    }

    body {
        margin: 0;
        font-family: Arial, sans-serif;
        color: #172033;
        background: #fff;
    }

    .car-details-page {
        padding-bottom: 70px;
    }

    /* ================= HERO ================= */

    .car-details-hero {
        width: calc(100% - 60px);
        height: 210px;
        margin: 0 auto 50px;

        border-radius: 0 0 30px 30px;

        background:
            linear-gradient(
                rgba(19, 55, 73, 0.62),
                rgba(19, 55, 73, 0.62)
            ),
            url('{{ asset('images/car-banner.jpg') }}');

        background-size: cover;
        background-position: center;

        display: flex;
        align-items: center;
        justify-content: center;
    }

    .car-details-hero h1 {
        color: #fff;
        font-size: 40px;
        font-weight: 700;
        margin: 0;
    }


    /* ================= MAIN LAYOUT ================= */

    .details-container {
        width: calc(100% - 140px);
        max-width: 1160px;
        margin: auto;

        display: grid;
        grid-template-columns: minmax(0, 1fr) 360px;
        gap: 30px;

        align-items: start;
    }


    /* ================= LEFT ================= */

    .details-left {
        min-width: 0;
    }


    /* ================= TITLE ================= */

    .vehicle-title-card {
        background: #fbf9f7;
        border: 1px solid #eee7e2;
        border-radius: 20px;

        padding: 25px 28px;
        margin-bottom: 30px;
    }

    .vehicle-title-card h2 {
        margin: 0 0 5px;

        font-size: 30px;
        color: #172033;
    }

    .vehicle-location {
        color: #999;
        font-size: 15px;
    }

    .vehicle-location i {
        color: #f4512a;
        margin-right: 5px;
    }


    /* ================= IMAGE ================= */

    .main-car-image {
        width: 100%;
        height: 390px;

        border-radius: 20px;
        overflow: hidden;

        background: #eee;

        margin-bottom: 32px;
    }

    .main-car-image img {
        width: 100%;
        height: 100%;

        object-fit: cover;
        display: block;
    }


    /* ================= OVERVIEW ================= */

    .section-title {
        font-size: 22px;
        margin: 0 0 18px;
        color: #172033;
    }

    .overview-text {
        font-size: 16px;
        line-height: 1.8;
        color: #526071;

        margin-bottom: 35px;
    }


    /* ================= FEATURES ================= */

    .features-section {
        border-top: 1px solid #eee;

        padding-top: 32px;
        margin-top: 30px;
    }

    .features-grid {
        display: grid;

        grid-template-columns: repeat(4, 1fr);

        gap: 15px;
    }

    .feature-card {
        border: 1px solid #e7e7e7;

        border-radius: 12px;

        min-height: 90px;

        display: flex;

        flex-direction: column;

        justify-content: center;

        align-items: center;

        text-align: center;

        padding: 12px;

        transition: 0.2s;
    }

    .feature-card:hover {
        border-color: #f4512a;
    }

    .feature-card i {
        font-size: 24px;

        margin-bottom: 10px;

        color: #172033;
    }

    .feature-card span {
        font-size: 13px;

        color: #555;
    }


    /* ================= FAQ ================= */

    .faq-section {
        border-top: 1px solid #eee;

        margin-top: 30px;

        padding-top: 32px;
    }

    .faq-item {
        margin-bottom: 15px;
    }

    .faq-item summary {
        list-style: none;

        background: #fff1ef;

        border-radius: 14px;

        padding: 20px 24px;

        cursor: pointer;

        font-size: 18px;

        color: #263653;

        display: flex;

        justify-content: space-between;

        align-items: center;
    }

    .faq-item summary::-webkit-details-marker {
        display: none;
    }

    .faq-item summary::after {
        content: "⌄";

        font-size: 28px;

        font-weight: bold;
    }

    .faq-item[open] summary::after {
        content: "⌃";
    }

    .faq-answer {
        padding: 18px 24px;

        color: #687386;

        line-height: 1.7;

        border: 1px solid #eee;

        border-top: none;

        border-radius: 0 0 14px 14px;
    }


    /* ================= BOOKING CARD ================= */

    .booking-card {
        background: #fff;

        border-radius: 15px;

        padding: 25px;

        box-shadow:
            0 10px 35px rgba(0, 0, 0, 0.08);

        position: sticky;

        top: 20px;
    }

    .booking-price {
        font-size: 35px;

        font-weight: 700;

        color: #172033;

        margin-bottom: 8px;
    }

    .booking-price span {
        font-size: 15px;

        color: #f4512a;

        font-weight: 400;
    }

    .booking-divider {
        border: none;

        border-top: 1px solid #eee;

        margin: 25px 0;
    }


    /* ================= QUICK SPECS ================= */

    .quick-spec {
        display: grid;

        grid-template-columns: 45px 1fr auto;

        align-items: center;

        padding: 15px 0;

        border-bottom: 1px solid #eee;
    }

    .quick-spec i {
        color: #f4512a;

        font-size: 22px;
    }

    .quick-spec span {
        color: #555;

        font-size: 14px;
    }

    .quick-spec strong {
        color: #172033;

        font-size: 14px;
    }


    /* ================= INFO ================= */

    .booking-info {
        background: #d9f6ff;

        border-radius: 6px;

        padding: 13px;

        color: #17627b;

        font-size: 14px;

        line-height: 1.5;

        margin-bottom: 20px;
    }


    /* ================= AVAILABILITY MESSAGE ================= */

    .availability-message {
        display: none;

        border-radius: 8px;

        padding: 12px 14px;

        margin-bottom: 15px;

        font-size: 13px;

        line-height: 1.5;
    }

    .availability-message.success {
        display: block;

        background: #ecfdf5;

        color: #047857;

        border: 1px solid #a7f3d0;
    }

    .availability-message.warning {
        display: block;

        background: #fff7ed;

        color: #c2410c;

        border: 1px solid #fed7aa;
    }

    .availability-message.error {
        display: block;

        background: #fef2f2;

        color: #b91c1c;

        border: 1px solid #fecaca;
    }


    /* ================= FORM ================= */

    .booking-form label {
        display: block;

        margin: 15px 0 7px;

        font-size: 14px;

        color: #172033;
    }

    .booking-form input,
    .booking-form select {
        width: 100%;

        height: 50px;

        border: 1px solid #d9dfe6;

        border-radius: 7px;

        padding: 0 14px;

        font-size: 14px;

        outline: none;
    }

    .booking-form input:focus,
    .booking-form select:focus {
        border-color: #f4512a;

        box-shadow: 0 0 0 3px rgba(244, 81, 42, 0.08);
    }

    .booking-form input:invalid {
        box-shadow: none;
    }


    /* ================= TWO COLUMN ================= */

    .form-row {
        display: grid;

        grid-template-columns: 1fr 1fr;

        gap: 12px;
    }


    /* ================= BUTTON ================= */

    .continue-btn {
        width: 100%;

        height: 50px;

        border: none;

        border-radius: 30px;

        background: #f4512a;

        color: #fff;

        font-size: 15px;

        font-weight: 700;

        cursor: pointer;

        margin-top: 20px;

        transition: 0.2s;

        display: flex;

        align-items: center;

        justify-content: center;

        gap: 8px;

        text-decoration: none;
    }

    .continue-btn:hover {
        background: #dc3d1c;

        color: #fff;
    }

    .continue-btn:disabled {
        background: #b8b8b8;

        cursor: not-allowed;

        transform: none;
    }


    /* ================= PRICE SUMMARY ================= */

    .price-summary {
        background: #fafafa;

        border-radius: 10px;

        padding: 15px;

        margin-top: 20px;

        display: none;
    }

    .price-summary-row {
        display: flex;

        justify-content: space-between;

        padding: 7px 0;

        font-size: 14px;
    }

    .price-summary-row.total {
        border-top: 1px solid #ddd;

        margin-top: 8px;

        padding-top: 12px;

        font-weight: 700;

        font-size: 17px;
    }


    /* ================= ERROR FROM BACKEND ================= */

    .booking-error {
        background: #fef2f2;

        border: 1px solid #fecaca;

        color: #b91c1c;

        border-radius: 8px;

        padding: 12px 14px;

        margin-bottom: 18px;

        font-size: 13px;

        line-height: 1.5;
    }


    /* ================= RESPONSIVE ================= */

    @media(max-width: 1000px) {

        .details-container {
            width: calc(100% - 50px);

            grid-template-columns: 1fr;
        }

        .booking-card {
            position: static;
        }

        .features-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }


    @media(max-width: 600px) {

        .car-details-hero {
            width: calc(100% - 30px);

            height: 170px;
        }

        .car-details-hero h1 {
            font-size: 28px;
        }

        .details-container {
            width: calc(100% - 30px);
        }

        .vehicle-title-card h2 {
            font-size: 24px;
        }

        .main-car-image {
            height: 250px;
        }

        .features-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .form-row {
            grid-template-columns: 1fr;
        }
    }
</style>


<div class="car-details-page">


    <!-- ================================================= -->
    <!-- HERO -->
    <!-- ================================================= -->

    <section class="car-details-hero">

        <h1>
            Car Details
        </h1>

    </section>


    <!-- ================================================= -->
    <!-- MAIN CONTENT -->
    <!-- ================================================= -->

    <div class="details-container">


        <!-- ================================================= -->
        <!-- LEFT -->
        <!-- ================================================= -->

        <div class="details-left">


            <!-- VEHICLE TITLE -->

            <div class="vehicle-title-card">

                <h2>
                    {{ $car->vehicle_name }}
                </h2>

                <div class="vehicle-location">

                    <i class="fa-solid fa-location-dot"></i>

                    {{ $car->pickup_location ?? 'Downtown Riyadh' }}

                </div>

            </div>


            <!-- MAIN IMAGE -->

            <div class="main-car-image">

                @if($car->image)

                    <img
                        src="{{ asset('images/vehicles/' . $car->image) }}"
                        alt="{{ $car->vehicle_name }}"
                    >

                @else

                    <img
                        src="{{ asset('images/default-car.jpg') }}"
                        alt="Vehicle"
                    >

                @endif

            </div>


            <!-- OVERVIEW -->

            <section>

                <h2 class="section-title">
                    Overview
                </h2>

                <p class="overview-text">

                    {{ $car->description ??
                        'Ready for every journey, this vehicle is built to handle both city roads and outstation adventures with ease. Its comfortable seating, spacious cabin, and smooth drive make long trips enjoyable for you and your passengers. With a focus on safety and reliability, this vehicle is regularly maintained to ensure excellent performance.'
                    }}

                </p>

            </section>


            <!-- ================================================= -->
            <!-- FEATURES -->
            <!-- ================================================= -->

            <section class="features-section">

                <h2 class="section-title">
                    Vehicle Features
                </h2>

                <div class="features-grid">

                    <div class="feature-card">
                        <i class="fa-solid fa-gears"></i>

                        <span>
                            {{ $car->transmission }}
                        </span>
                    </div>

                    <div class="feature-card">
                        <i class="fa-solid fa-gas-pump"></i>

                        <span>
                            {{ $car->fuel_type }}
                        </span>
                    </div>

                    <div class="feature-card">
                        <i class="fa-solid fa-users"></i>

                        <span>
                            {{ $car->seats }} Seats
                        </span>
                    </div>

                    <div class="feature-card">
                        <i class="fa-solid fa-car"></i>

                        <span>
                            {{ $car->vehicle_type ?? 'Car' }}
                        </span>
                    </div>

                    <div class="feature-card">
                        <i class="fa-solid fa-building"></i>

                        <span>
                            {{ $car->brand }}
                        </span>
                    </div>

                    <div class="feature-card">
                        <i class="fa-solid fa-car-side"></i>

                        <span>
                            {{ $car->model }}
                        </span>
                    </div>

                    <div class="feature-card">
                        <i class="fa-solid fa-id-card"></i>

                        <span>
                            {{ $car->vehicle_number }}
                        </span>
                    </div>

                    <div class="feature-card">
                        <i class="fa-solid fa-circle-check"></i>

                        <span>
                            {{ ucfirst($car->status) }}
                        </span>
                    </div>

                </div>

            </section>


            <!-- ================================================= -->
            <!-- FAQ -->
            <!-- ================================================= -->

            <section class="faq-section">

                <h2 class="section-title">
                    Frequently Asked Questions
                </h2>

                <details class="faq-item">

                    <summary>
                        What documents do I need to rent a car?
                    </summary>

                    <div class="faq-answer">

                        You will generally need a valid driving license,
                        identification document and the required booking
                        information before collecting the vehicle.

                    </div>

                </details>


                <details class="faq-item">

                    <summary>
                        Can I modify or cancel my booking?
                    </summary>

                    <div class="faq-answer">

                        Yes. Booking modifications and cancellations are
                        subject to the rental company's cancellation policy.

                    </div>

                </details>


                <details class="faq-item">

                    <summary>
                        Is insurance included in the rental price?
                    </summary>

                    <div class="faq-answer">

                        Insurance coverage depends on the vehicle and rental
                        package selected.

                    </div>

                </details>


                <details class="faq-item">

                    <summary>
                        Do you offer airport pickup and drop-off?
                    </summary>

                    <div class="faq-answer">

                        Airport pickup and drop-off can be provided depending
                        on the selected location and availability.

                    </div>

                </details>


                <details class="faq-item">

                    <summary>
                        What payment methods are accepted?
                    </summary>

                    <div class="faq-answer">

                        Online payment options can be provided during the
                        booking process.

                    </div>

                </details>

            </section>


        </div>


        <!-- ================================================= -->
        <!-- RIGHT BOOKING CARD -->
        <!-- ================================================= -->

        <aside class="booking-card">


            <!-- PRICE -->

            <div class="booking-price">

                ₹{{ number_format($car->price_per_day, 0) }}

                <span>
                    / day
                </span>

            </div>


            <hr class="booking-divider">


            <!-- QUICK INFORMATION -->

            <div class="quick-spec">

                <i class="fa-solid fa-snowflake"></i>

                <span>
                    Air Conditioning
                </span>

                <strong>
                    Yes
                </strong>

            </div>


            <div class="quick-spec">

                <i class="fa-solid fa-users"></i>

                <span>
                    Seats
                </span>

                <strong>
                    {{ $car->seats }}
                </strong>

            </div>


            <div class="quick-spec">

                <i class="fa-solid fa-gears"></i>

                <span>
                    Transmission
                </span>

                <strong>
                    {{ $car->transmission }}
                </strong>

            </div>


            <div class="quick-spec">

                <i class="fa-solid fa-gas-pump"></i>

                <span>
                    Fuel
                </span>

                <strong>
                    {{ $car->fuel_type }}
                </strong>

            </div>


            <hr class="booking-divider">


            <!-- INFO -->

            <div class="booking-info">

                Select your rental dates below.
                The system will prevent double-booking
                of this vehicle.

            </div>


            <!-- BACKEND ERROR -->

            @if(session('error'))

                <div class="booking-error">

                    <i class="fa-solid fa-circle-exclamation"></i>

                    {{ session('error') }}

                </div>

            @endif


            @if($errors->any())

                <div class="booking-error">

                    <strong>
                        Please fix the following:
                    </strong>

                    <ul style="margin:8px 0 0;padding-left:18px;">

                        @foreach($errors->all() as $error)

                            <li>
                                {{ $error }}
                            </li>

                        @endforeach

                    </ul>

                </div>

            @endif


            <!-- ================================================= -->
            <!-- BOOKING FORM -->
            <!-- ================================================= -->

            <form
                action="{{ route('booking.store') }}"
                method="POST"
                class="booking-form"
                id="bookingForm"
            >

                @csrf

                <input
                    type="hidden"
                    name="vehicle_id"
                    value="{{ $car->id }}"
                >


                <!-- PASSENGERS -->

                <label>
                    Passengers
                </label>

                <input
                    type="number"
                    name="passengers"
                    value="{{ old('passengers', 1) }}"
                    min="1"
                    max="{{ $car->seats }}"
                    required
                >


                <!-- PICKUP LOCATION -->

                <label>
                    Pickup Location
                </label>

                <input
                    type="text"
                    name="pickup_location"
                    value="{{ old('pickup_location') }}"
                    placeholder="Enter pickup location"
                    required
                >


                <!-- RETURN LOCATION -->

                <label>
                    Return Location
                </label>

                <input
                    type="text"
                    name="drop_location"
                    value="{{ old('drop_location') }}"
                    placeholder="Enter return location"
                    required
                >


                <!-- DATES -->

                <div class="form-row">

                    <div>

                        <label>
                            Pickup Date
                        </label>

                        <input
                            type="date"
                            name="pickup_date"
                            id="pickup_date"
                            value="{{ old('pickup_date') }}"
                            required
                        >

                    </div>


                    <div>

                        <label>
                            Return Date
                        </label>

                        <input
                            type="date"
                            name="drop_date"
                            id="return_date"
                            value="{{ old('drop_date') }}"
                            required
                        >

                    </div>

                </div>


                <!-- AVAILABILITY MESSAGE -->

                <div
                    id="availabilityMessage"
                    class="availability-message"
                ></div>


                <!-- PRICE SUMMARY -->

                <div
                    class="price-summary"
                    id="priceSummary"
                >

                    <div class="price-summary-row">

                        <span>
                            Price / Day
                        </span>

                        <strong>
                            ₹{{ number_format($car->price_per_day, 0) }}
                        </strong>

                    </div>


                    <div class="price-summary-row">

                        <span>
                            Rental Days
                        </span>

                        <strong id="rentalDays">
                            0
                        </strong>

                    </div>


                    <div class="price-summary-row total">

                        <span>
                            Total
                        </span>

                        <strong id="totalPrice">
                            ₹0
                        </strong>

                    </div>

                </div>


                <!-- BUTTON -->

                @auth

                    <button
                        type="submit"
                        class="continue-btn"
                        id="bookingButton"
                    >

                        Continue Booking

                        <span>
                            →
                        </span>

                    </button>

                @else

                    <a
                        href="{{ route('login') }}"
                        class="continue-btn"
                    >

                        Continue to Sign In

                        <span>
                            →
                        </span>

                    </a>

                @endauth

            </form>


        </aside>


    </div>

</div>


<script>

    /*
    |--------------------------------------------------------------------------
    | Elements
    |--------------------------------------------------------------------------
    */

    const pickupDate =
        document.getElementById('pickup_date');

    const returnDate =
        document.getElementById('return_date');

    const priceSummary =
        document.getElementById('priceSummary');

    const rentalDays =
        document.getElementById('rentalDays');

    const totalPrice =
        document.getElementById('totalPrice');

    const availabilityMessage =
        document.getElementById('availabilityMessage');

    const bookingButton =
        document.getElementById('bookingButton');

    const bookingForm =
        document.getElementById('bookingForm');

    const pricePerDay =
        {{ $car->price_per_day }};


    /*
    |--------------------------------------------------------------------------
    | Today's Date
    |--------------------------------------------------------------------------
    */

    const today =
        new Date().toISOString().split('T')[0];


    /*
    |--------------------------------------------------------------------------
    | Prevent Past Dates
    |--------------------------------------------------------------------------
    */

    pickupDate.min = today;

    returnDate.min = today;


    /*
    |--------------------------------------------------------------------------
    | Update Return Date Minimum
    |--------------------------------------------------------------------------
    */

    pickupDate.addEventListener(
        'change',
        function () {

            returnDate.min = this.value;

            if (
                returnDate.value &&
                returnDate.value < this.value
            ) {

                returnDate.value = '';

            }

            calculatePrice();

        }
    );


    /*
    |--------------------------------------------------------------------------
    | Calculate Price
    |--------------------------------------------------------------------------
    */

    function calculatePrice() {

        if (
            !pickupDate.value ||
            !returnDate.value
        ) {

            priceSummary.style.display = 'none';

            availabilityMessage.className =
                'availability-message';

            availabilityMessage.innerHTML = '';

            if (bookingButton) {
                bookingButton.disabled = false;
            }

            return;
        }


        const pickup =
            new Date(
                pickupDate.value + 'T00:00:00'
            );

        const returning =
            new Date(
                returnDate.value + 'T00:00:00'
            );


        const difference =
            returning.getTime() -
            pickup.getTime();


        const days =
            Math.ceil(
                difference /
                (1000 * 60 * 60 * 24)
            );


        /*
        |--------------------------------------------------------------------------
        | Invalid Dates
        |--------------------------------------------------------------------------
        */

        if (days <= 0) {

            priceSummary.style.display = 'none';

            availabilityMessage.className =
                'availability-message warning';

            availabilityMessage.innerHTML = `
                <i class="fa-solid fa-triangle-exclamation"></i>
                Return date must be after the pickup date.
            `;

            if (bookingButton) {
                bookingButton.disabled = true;
            }

            return;
        }


        /*
        |--------------------------------------------------------------------------
        | Calculate Total
        |--------------------------------------------------------------------------
        */

        const total =
            days * pricePerDay;


        rentalDays.innerText =
            days;


        totalPrice.innerText =
            '₹' +
            total.toLocaleString('en-IN');


        priceSummary.style.display =
            'block';


        /*
        |--------------------------------------------------------------------------
        | Frontend Availability Message
        |--------------------------------------------------------------------------
        |
        | Final availability is checked by Laravel backend.
        |
        */

        availabilityMessage.className =
            'availability-message success';

        availabilityMessage.innerHTML = `
            <i class="fa-solid fa-circle-check"></i>
            These dates are valid. Vehicle availability will be
            confirmed when you submit the booking.
        `;


        if (bookingButton) {
            bookingButton.disabled = false;
        }

    }


    /*
    |--------------------------------------------------------------------------
    | Date Change Events
    |--------------------------------------------------------------------------
    */

    pickupDate.addEventListener(
        'change',
        calculatePrice
    );

    returnDate.addEventListener(
        'change',
        calculatePrice
    );


    /*
    |--------------------------------------------------------------------------
    | Prevent Invalid Submit
    |--------------------------------------------------------------------------
    */

    if (bookingForm) {

        bookingForm.addEventListener(
            'submit',
            function (event) {

                if (
                    !pickupDate.value ||
                    !returnDate.value
                ) {

                    event.preventDefault();

                    availabilityMessage.className =
                        'availability-message warning';

                    availabilityMessage.innerHTML = `
                        <i class="fa-solid fa-triangle-exclamation"></i>
                        Please select pickup and return dates.
                    `;

                    return;
                }


                if (
                    returnDate.value <= pickupDate.value
                ) {

                    event.preventDefault();

                    availabilityMessage.className =
                        'availability-message error';

                    availabilityMessage.innerHTML = `
                        <i class="fa-solid fa-circle-exclamation"></i>
                        Return date must be after the pickup date.
                    `;

                    return;
                }

            }
        );

    }


    /*
    |--------------------------------------------------------------------------
    | Calculate Existing Old Values
    |--------------------------------------------------------------------------
    */

    document.addEventListener(
        'DOMContentLoaded',
        function () {

            if (
                pickupDate.value &&
                returnDate.value
            ) {

                returnDate.min =
                    pickupDate.value;

                calculatePrice();

            }

        }
    );

</script>


@include('components.footer')