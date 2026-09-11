{{-- =========================================================
HEADER
========================================================= --}}

@include('components.header')


{{-- =========================================================
CUSTOM CSS
========================================================= --}}

<style>
    /* =========================
       SEARCH RESULTS
    ========================= */

    .search-result-info {
        background: #fff;
        border-radius: 12px;
        padding: 18px 22px;
        margin-bottom: 30px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.06);
        border-left: 4px solid #ff4b2b;
    }

    .search-result-info strong {
        color: #ff4b2b;
    }


    /* =========================
       VEHICLE GRID
    ========================= */

    .cars-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 25px;
    }


    /* =========================
       VEHICLE CARD
    ========================= */

    .car-card {
        background: #ffffff;
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 5px 25px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
    }

    .car-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.12);
    }


    /* =========================
       VEHICLE IMAGE
    ========================= */

    .car-image {
        width: 100%;
        height: 220px;
        overflow: hidden;
        background: #f5f5f5;
    }

    .car-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        transition: transform 0.4s ease;
    }

    .car-card:hover .car-image img {
        transform: scale(1.05);
    }


    .no-car-image {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #888;
        background: #f5f5f5;
    }


    /* =========================
       VEHICLE CONTENT
    ========================= */

    .car-content {
        padding: 20px;
    }

    .car-top {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 15px;
        margin-bottom: 15px;
    }

    .car-top h3 {
        margin: 0;
        font-size: 20px;
        font-weight: 700;
        color: #111;
    }


    /* =========================
       PRICE
    ========================= */

    .car-price {
        color: #ff4b2b;
        font-size: 18px;
        font-weight: 700;
        white-space: nowrap;
    }

    .car-price small {
        color: #777;
        font-size: 11px;
        font-weight: 400;
    }


    /* =========================
       CAR INFO
    ========================= */

    .car-info {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 10px;
    }

    .car-info span {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        background: #f7f7f7;
        padding: 7px 9px;
        border-radius: 6px;
        color: #555;
        font-size: 12px;
    }

    .car-info i {
        color: #ff4b2b;
    }


    /* =========================
       VIEW DETAILS BUTTON
    ========================= */

    .book-btn {
        display: block;
        width: 100%;
        text-align: center;
        background: #ff4b2b;
        color: #fff !important;
        text-decoration: none;
        padding: 12px 15px;
        border-radius: 7px;
        margin-top: 18px;
        font-size: 14px;
        font-weight: 600;
        transition: 0.3s;
    }

    .book-btn:hover {
        background: #e63d20;
    }


    /* =========================
       NO RESULTS
    ========================= */

    .no-search-results {
        text-align: center;
        background: #fff;
        border-radius: 15px;
        padding: 60px 20px;
        box-shadow: 0 5px 25px rgba(0, 0, 0, 0.06);
    }

    .no-results-icon {
        width: 65px;
        height: 65px;
        margin: 0 auto 20px;
        border-radius: 50%;
        background: #fff1ed;
        color: #ff4b2b;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 25px;
    }

    .no-search-results h3 {
        margin-bottom: 10px;
    }

    .no-search-results p {
        color: #777;
        margin-bottom: 20px;
    }


    /* =========================
       MOBILE
    ========================= */

    @media (max-width: 900px) {

        .cars-grid {
            grid-template-columns: repeat(2, 1fr);
        }

    }


    @media (max-width: 600px) {

        .cars-grid {
            grid-template-columns: 1fr;
        }

        .car-top {
            flex-direction: column;
        }

        .car-price {
            font-size: 17px;
        }

    }
</style>



{{-- =========================================================
HERO
========================================================= --}}

<section class="hero">

    <div class="container">

        <div class="hero-image">

            <div class="hero-content">

                <h1>
                    Discover Your Next Adventure with Us
                </h1>

                <p>
                    Find the perfect car for your next journey.
                    Easy booking, affordable prices and reliable vehicles.
                </p>

                <a href="{{ url('/cars') }}" class="hero-btn">

                    Explore Cars

                    <i class="fa-solid fa-arrow-right" style="margin-left:10px;"></i>

                </a>

            </div>

        </div>

    </div>

</section>



{{-- =========================================================
SEARCH
========================================================= --}}

<section class="search-wrapper">

    <div class="container">

        <div class="search-box">

            <div class="search-title">

                <h2>
                    Find Your Perfect Vehicle
                </h2>

                <p>
                    Search available cars according to your requirements.
                </p>

            </div>


            {{-- IMPORTANT:
            Search stays on HOME page
            --}}

            <form action="{{ route('home') }}" method="GET">

                <div class="search-fields">


                    {{-- Pickup City --}}

                    <div class="field">

                        <label>
                            Pickup City
                        </label>

                        <input type="text" name="pickup_city" value="{{ request('pickup_city') }}"
                            placeholder="Enter pickup city">

                    </div>



                    {{-- Vehicle Type --}}

                    <div class="field">

                        <label>
                            Vehicle Type
                        </label>

                        <select name="type">

                            <option value="">
                                Select vehicle
                            </option>

                            <option value="car" {{ request('type') == 'car' ? 'selected' : '' }}>
                                Car
                            </option>

                            <option value="bike" {{ request('type') == 'bike' ? 'selected' : '' }}>
                                Bike
                            </option>

                            <option value="suv" {{ request('type') == 'suv' ? 'selected' : '' }}>
                                SUV
                            </option>

                        </select>

                    </div>



                    {{-- Pickup Date --}}

                    <div class="field">

                        <label>
                            Pickup Date
                        </label>

                        <input type="date" name="pickup_date" value="{{ request('pickup_date') }}">

                    </div>



                    {{-- Return Date --}}

                    <div class="field">

                        <label>
                            Return Date
                        </label>

                        <input type="date" name="return_date" value="{{ request('return_date') }}">

                    </div>

                </div>



                {{-- Search Button --}}

                <button type="submit" class="search-button">

                    <i class="fa-solid fa-magnifying-glass"></i>

                    Search Vehicles

                </button>

            </form>

        </div>

    </div>

</section>



{{-- =========================================================
VEHICLES
========================================================= --}}

<section class="section">

    <div class="container">


        {{-- Section Heading --}}

        <div class="section-heading">

            @if(
                    request()->hasAny([
                        'pickup_city',
                        'type',
                        'pickup_date',
                        'return_date'
                    ])
                )

                <div class="small-title">
                    SEARCH RESULTS
                </div>

                <h2>
                    Available Vehicles
                </h2>

                <p>
                    Vehicles matching your selected requirements.
                </p>

            @else

                <div class="small-title">
                    OUR FLEET
                </div>

                <h2>
                    Featured Vehicles
                </h2>

                <p>
                    Choose from our wide range of clean, comfortable
                    and well-maintained vehicles.
                </p>

            @endif

        </div>



        {{-- Search Information --}}

        @if(
                request()->hasAny([
                    'pickup_city',
                    'type',
                    'pickup_date',
                    'return_date'
                ])
            )

            <div class="search-result-info">

                <strong>
                    Search:
                </strong>

                @if(request('pickup_city'))

                    Pickup City:
                    {{ request('pickup_city') }}

                @endif


                @if(request('type'))

                    | Vehicle:
                    {{ ucfirst(request('type')) }}

                @endif


                @if(request('pickup_date'))

                    | Pickup:
                    {{ \Carbon\Carbon::parse(request('pickup_date'))->format('d M Y') }}

                @endif


                @if(request('return_date'))

                    | Return:
                    {{ \Carbon\Carbon::parse(request('return_date'))->format('d M Y') }}

                @endif

            </div>

        @endif



        {{-- =====================================================
        VEHICLE CARDS
        ====================================================== --}}

        @if(isset($cars) && $cars->count() > 0)

            <div class="cars-grid">

                @foreach($cars as $car)

                    <div class="car-card">


                        {{-- Vehicle Image --}}

                        <div class="car-image">

                            @if($car->image)

                                <img src="{{ asset('images/vehicles/' . $car->image) }}" alt="{{ $car->vehicle_name }}">

                            @else

                                <div class="no-car-image">

                                    <i class="fa-solid fa-car"></i>

                                </div>

                            @endif

                        </div>



                        {{-- Vehicle Content --}}

                        <div class="car-content">


                            {{-- Name + Price --}}

                            <div class="car-top">

                                <h3>
                                    {{ $car->vehicle_name }}
                                </h3>

                                <div class="car-price">

                                    ₹{{ number_format($car->price_per_day, 2) }}

                                    <small>
                                        /day
                                    </small>

                                </div>

                            </div>



                            {{-- Brand / Model --}}

                            <p style="
                                            margin-top:-8px;
                                            margin-bottom:15px;
                                            color:#777;
                                            font-size:13px;
                                        ">

                                {{ $car->brand }}

                                @if($car->model)

                                    {{ $car->model }}

                                @endif

                            </p>



                            {{-- Vehicle Information --}}

                            <div class="car-info">


                                {{-- Seats --}}

                                <span>

                                    <i class="fa-solid fa-user-group"></i>

                                    {{ $car->seats }}

                                    Seats

                                </span>



                                {{-- Transmission --}}

                                <span>

                                    <i class="fa-solid fa-gears"></i>

                                    {{ ucfirst($car->transmission) }}

                                </span>

                            </div>



                            <div class="car-info">


                                {{-- Fuel --}}

                                <span>

                                    <i class="fa-solid fa-gas-pump"></i>

                                    {{ ucfirst($car->fuel_type) }}

                                </span>



                                {{-- Vehicle Type --}}

                                <span>

                                    <i class="fa-solid fa-car"></i>

                                    {{ ucfirst($car->vehicle_type) }}

                                </span>

                            </div>



                            {{-- View Details --}}

                            <a href="{{ route('cars.show', $car->id) }}" class="book-btn">

                                View Details

                            </a>

                        </div>

                    </div>

                @endforeach

            </div>



            {{-- View All Vehicles --}}

            <div style="
                        text-align:center;
                        margin-top:35px;
                    ">

                <a href="{{ url('/cars') }}" class="hero-btn">

                    View All Vehicles

                    <i class="fa-solid fa-arrow-right" style="margin-left:8px;"></i>

                </a>

            </div>


        @elseif(
                request()->hasAny([
                    'pickup_city',
                    'type',
                    'pickup_date',
                    'return_date'
                ])
            )


            {{-- =================================================
            NO SEARCH RESULTS
            ================================================== --}}

            <div class="no-search-results">

                <div class="no-results-icon">

                    <i class="fa-solid fa-car"></i>

                </div>

                <h3>
                    No Vehicles Found
                </h3>

                <p>
                    No available vehicles match your selected
                    vehicle type.
                </p>

                <a href="{{ route('home') }}" class="hero-btn">

                    View All Vehicles

                </a>

            </div>


        @endif

    </div>

</section>



{{-- =========================================================
WHY CHOOSE US
========================================================= --}}

<section class="section why-section">

    <div class="container">

        <div class="section-heading">

            <div class="small-title">
                Why Choose Us
            </div>

            <h2>
                Your Journey, Our Responsibility
            </h2>

            <p>
                We make vehicle rental simple, safe and convenient.
            </p>

        </div>


        <div class="why-grid">


            {{-- Quality Vehicles --}}

            <div class="why-card">

                <div class="why-icon">

                    <i class="fa-solid fa-car"></i>

                </div>

                <h3>
                    Quality Vehicles
                </h3>

                <p>
                    Our vehicles are regularly maintained
                    and inspected for your safety.
                </p>

            </div>



            {{-- Affordable Prices --}}

            <div class="why-card">

                <div class="why-icon">

                    <i class="fa-solid fa-wallet"></i>

                </div>

                <h3>
                    Affordable Prices
                </h3>

                <p>
                    Get competitive rental prices with
                    transparent pricing and no hidden fees.
                </p>

            </div>



            {{-- 24/7 Support --}}

            <div class="why-card">

                <div class="why-icon">

                    <i class="fa-solid fa-headset"></i>

                </div>

                <h3>
                    24/7 Support
                </h3>

                <p>
                    Our support team is always available
                    whenever you need assistance.
                </p>

            </div>

        </div>

    </div>

</section>



{{-- =========================================================
SERVICES
========================================================= --}}

<section class="section">

    <div class="container">

        <div class="section-heading">

            <div class="small-title">
                Our Services
            </div>

            <h2>
                Everything You Need
            </h2>

            <p>
                Complete rental solutions for your personal
                and business transportation needs.
            </p>

        </div>


        <div class="services-grid">


            {{-- Car Rental --}}

            <div class="service-card">

                <i class="fa-solid fa-car"></i>

                <h3>
                    Car Rental
                </h3>

                <p>
                    Rent comfortable and reliable cars
                    for your trips.
                </p>

            </div>



            {{-- Bike Rental --}}

            <div class="service-card">

                <i class="fa-solid fa-motorcycle"></i>

                <h3>
                    Bike Rental
                </h3>

                <p>
                    Affordable bikes for city travel
                    and short journeys.
                </p>

            </div>



            {{-- Easy Booking --}}

            <div class="service-card">

                <i class="fa-solid fa-calendar-check"></i>

                <h3>
                    Easy Booking
                </h3>

                <p>
                    Book your vehicle online quickly
                    and securely.
                </p>

            </div>



            {{-- Pickup & Drop --}}

            <div class="service-card">

                <i class="fa-solid fa-location-dot"></i>

                <h3>
                    Pickup & Drop
                </h3>

                <p>
                    Convenient pickup and drop-off
                    services at selected locations.
                </p>

            </div>

        </div>

    </div>

</section>



{{-- =========================================================
CTA
========================================================= --}}

<section class="cta">

    <div class="container">

        <div class="cta-box">

            <h2>
                Ready to Start Your Journey?
            </h2>

            <p>
                Find your perfect vehicle and book your next adventure today.
            </p>

            <a href="{{ url('/cars') }}" class="hero-btn">

                Browse Vehicles

            </a>

        </div>

    </div>

</section>
@include("components.footer")