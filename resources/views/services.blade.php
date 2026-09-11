@include('components.header')
@section('title', 'Services | CarRental')



<style>

    .services-page {
        font-family: 'Poppins', sans-serif;
        background: #fff;
        color: #202020;
        min-height: 600px;
    }


    /* HERO */

    .services-hero {
        width: 100%;
        height: 150px;

        background:
            linear-gradient(
                rgba(20, 57, 68, .65),
                rgba(20, 57, 68, .65)
            ),
            url('{{ asset('images/about-car.jpg') }}');

        background-size: cover;
        background-position: center;

        display: flex;
        align-items: center;
        justify-content: center;
    }

    .services-hero h1 {
        color: white;
        font-size: 35px;
    }


    /* SERVICES */

    .services-container {
        width: 90%;
        max-width: 1000px;

        margin: auto;

        padding: 45px 0 80px;
    }


    .services-heading {
        text-align: center;
        margin-bottom: 35px;
    }

    .services-heading small {
        color: #f4512a;
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
    }

    .services-heading h2 {
        font-size: 25px;
        margin-top: 6px;
    }

    .services-heading p {
        color: #888;
        font-size: 11px;
        max-width: 550px;
        margin: 8px auto;
    }


    /* GRID */

    .services-grid {
        display: grid;

        grid-template-columns:
            repeat(4, 1fr);

        gap: 12px;
    }


    .service-card {
        height: 190px;

        position: relative;
        border-radius: 7px;
        box-shadow:
            0 5px 15px rgba(0,0,0,.12);

        cursor: pointer;
    }


    .service-card img {
        width: 100%;
        height: 100%;

        object-fit: cover;

        transition: .4s;
    }


    .service-card:hover img {
        transform: scale(1.08);
    }


    .service-overlay {
        position: absolute;

        left: 7px;
        right: 7px;
        bottom: 7px;

        background: rgba(255,255,255,.95);

        border-radius: 4px;

        padding: 9px;

        text-align: center;
    }


    .service-overlay h3 {
        font-size: 11px;
        font-weight: 600;
    }


    /* DESCRIPTION */

    .service-details {
        margin-top: 45px;

        display: grid;

        grid-template-columns:
            repeat(2, 1fr);

        gap: 18px;
    }


    .detail-card {
        padding: 22px;

        border: 1px solid #eee;

        border-radius: 8px;

        display: flex;

        gap: 15px;
    }


    .detail-icon {
        width: 42px;
        height: 42px;

        flex-shrink: 0;

        background: #fff0eb;

        color: #f4512a;

        border-radius: 8px;

        display: flex;
        align-items: center;
        justify-content: center;
    }


    .detail-card h3 {
        font-size: 14px;
        margin-bottom: 5px;
    }


    .detail-card p {
        color: #777;
        font-size: 10px;
        line-height: 1.6;
    }


    /* CTA */

    .services-cta {
        margin-top: 45px;

        padding: 35px;

        border-radius: 10px;

        background: #202020;

        text-align: center;

        color: white;
    }


    .services-cta h2 {
        font-size: 23px;
        margin-bottom: 8px;
    }


    .services-cta p {
        color: #aaa;
        font-size: 11px;
        margin-bottom: 18px;
    }


    .services-btn {
        display: inline-block;

        background: #f4512a;
        color: white;

        padding: 10px 22px;

        border-radius: 20px;

        font-size: 11px;
        font-weight: 600;
    }


    @media(max-width: 900px) {

        .services-grid {
            grid-template-columns: 1fr 1fr;
        }

        .service-details {
            grid-template-columns: 1fr;
        }

    }


    @media(max-width: 600px) {

        .services-grid {
            grid-template-columns: 1fr;
        }

        .service-card {
            height: 200px;
        }

    }

</style>


<div class="services-page">


    <!-- HERO -->

    <section class="services-hero">

        <h1>
            Our Services
        </h1>

    </section>


    <!-- SERVICES -->

    <section class="services-container">


        <div class="services-heading">

            <small>
                WHAT WE OFFER
            </small>

            <h2>
                Our Services
            </h2>

            <p>
                Reliable rental solutions designed to make
                every journey comfortable and convenient.
            </p>

        </div>



        <div class="services-grid">


            <!-- Airport -->

            <div class="service-card">

                <img
                    src="{{ asset('images/airport-service.webp') }}"
                    alt="Airport Pickup"
                >

                <div class="service-overlay">

                    <h3>
                        Airport Pickup
                    </h3>

                </div>

            </div>



            <!-- Corporate -->

            <div class="service-card">

                <img
                    src="{{ asset('images/services.webp') }}"
                    alt="Corporate Rental"
                >

                <div class="service-overlay">

                    <h3>
                        Corporate Rental
                    </h3>

                </div>

            </div>



            <!-- Outstation -->

            <div class="service-card">

                <img
                    src="{{ asset('images/corprote.webp') }}"
                    alt="Outstation Trips"
                >

                <div class="service-overlay">

                    <h3>
                        Outstation Trips
                    </h3>

                </div>

            </div>



            <!-- Insurance -->

            <div class="service-card">

                <img
                    src="{{ asset('images/insurance.webp') }}"
                    alt="Full Insurance"
                >

                <div class="service-overlay">

                    <h3>
                        Full Insurance
                    </h3>

                </div>

            </div>


        </div>



        <!-- SERVICE DETAILS -->

        <div class="service-details">


            <div class="detail-card">

                <div class="detail-icon">
                    <i class="fa-solid fa-plane-arrival"></i>
                </div>

                <div>

                    <h3>
                        Airport Pickup
                    </h3>

                    <p>
                        Start your journey without waiting.
                        Our airport pickup service provides
                        convenient and reliable transportation
                        from the airport to your destination.
                    </p>

                </div>

            </div>



            <div class="detail-card">

                <div class="detail-icon">
                    <i class="fa-solid fa-briefcase"></i>
                </div>

                <div>

                    <h3>
                        Corporate Rental
                    </h3>

                    <p>
                        Flexible vehicle rental solutions
                        for business meetings, employee
                        transportation, and corporate travel.
                    </p>

                </div>

            </div>



            <div class="detail-card">

                <div class="detail-icon">
                    <i class="fa-solid fa-road"></i>
                </div>

                <div>

                    <h3>
                        Outstation Trips
                    </h3>

                    <p>
                        Travel beyond the city with comfortable
                        vehicles and flexible rental options
                        designed for long-distance journeys.
                    </p>

                </div>

            </div>



            <div class="detail-card">

                <div class="detail-icon">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>

                <div>

                    <h3>
                        Full Insurance
                    </h3>

                    <p>
                        Drive with confidence with insurance
                        coverage options designed to give you
                        additional protection during your rental.
                    </p>

                </div>

            </div>


        </div>



        <!-- CTA -->

        <div class="services-cta">

            <h2>
                Ready to Book Your Ride?
            </h2>

            <p>
                Choose your vehicle and start your journey today.
            </p>

            <a href="#" class="services-btn">
                Browse Cars →
            </a>

        </div>


    </section>

</div>

@include('components.footer')

