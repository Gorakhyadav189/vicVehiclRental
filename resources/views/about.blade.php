@include('components.header')   
<style>
    .about-page {
        font-family: 'Poppins', sans-serif;
        color: #1d1d1d;
    }

    .about-hero {
        background: #f7f7f7;
        padding: 70px 0;
    }

    .about-container {
        width: 90%;
        max-width: 1150px;
        margin: auto;

        display: grid;
        grid-template-columns: 1fr 1fr;
        align-items: center;
        gap: 60px;
    }

    .about-content small {
        display: inline-block;
        color: #f4512a;
        background: #fff0eb;
        padding: 7px 15px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        margin-bottom: 15px;
    }

    .about-content h1 {
        font-size: 48px;
        line-height: 1.2;
        margin-bottom: 20px;
    }

    .about-content h1 span {
        color: #f4512a;
    }

    .about-content p {
        color: #777;
        font-size: 14px;
        line-height: 1.8;
        max-width: 530px;
    }

    .about-image {
        position: relative;
    }

    .about-image img {
        width: 100%;
        height: 370px;
        object-fit: cover;
        border-radius: 18px;
        box-shadow: 0 20px 45px rgba(0, 0, 0, 0.12);
    }

    .experience-box {
        position: absolute;
        left: -20px;
        bottom: -20px;

        background: white;
        padding: 18px 25px;
        border-radius: 12px;

        box-shadow: 0 12px 30px rgba(0,0,0,0.12);
    }

    .experience-box strong {
        display: block;
        color: #f4512a;
        font-size: 25px;
    }

    .experience-box span {
        color: #777;
        font-size: 11px;
    }


    /* Features */

    .about-features {
        padding: 80px 0;
    }

    .about-section-container {
        width: 90%;
        max-width: 1100px;
        margin: auto;
    }

    .section-heading {
        text-align: center;
        margin-bottom: 45px;
    }

    .section-heading small {
        color: #f4512a;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .section-heading h2 {
        font-size: 34px;
        margin: 8px 0 12px;
    }

    .section-heading p {
        max-width: 620px;
        margin: auto;
        color: #777;
        font-size: 13px;
        line-height: 1.7;
    }

    .feature-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 22px;
    }

    .feature-card {
        padding: 30px 25px;
        border: 1px solid #eeeeee;
        border-radius: 12px;
        background: white;
        transition: 0.3s;
    }

    .feature-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.08);
        border-color: transparent;
    }

    .feature-icon {
        width: 48px;
        height: 48px;

        display: flex;
        align-items: center;
        justify-content: center;

        background: #fff0eb;
        color: #f4512a;

        border-radius: 10px;
        margin-bottom: 18px;
    }

    .feature-card h3 {
        font-size: 16px;
        margin-bottom: 10px;
    }

    .feature-card p {
        color: #777;
        font-size: 12px;
        line-height: 1.7;
    }


    /* Mission */

    .mission-section {
        background: #202020;
        padding: 75px 0;
        color: white;
    }

    .mission-container {
        width: 90%;
        max-width: 1100px;
        margin: auto;

        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 70px;
        align-items: center;
    }

    .mission-content small {
        color: #f4512a;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
    }

    .mission-content h2 {
        font-size: 34px;
        line-height: 1.3;
        margin: 12px 0 18px;
    }

    .mission-content p {
        color: #bbb;
        font-size: 13px;
        line-height: 1.8;
    }

    .mission-list {
        margin-top: 25px;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 18px;
    }

    .mission-item {
        display: flex;
        gap: 12px;
        align-items: center;
    }

    .mission-icon {
        width: 35px;
        height: 35px;
        flex-shrink: 0;

        display: flex;
        align-items: center;
        justify-content: center;

        background: #f4512a;
        border-radius: 8px;
    }

    .mission-item h4 {
        font-size: 12px;
        margin-bottom: 3px;
    }

    .mission-item span {
        color: #999;
        font-size: 10px;
    }


    /* CTA */

    .about-cta {
        padding: 70px 0;
    }

    .cta-box {
        width: 90%;
        max-width: 1050px;
        margin: auto;

        padding: 45px;

        text-align: center;

        border-radius: 15px;

        background: linear-gradient(
            120deg,
            #f4512a,
            #ff6b3d
        );

        color: white;
    }

    .cta-box h2 {
        font-size: 30px;
        margin-bottom: 10px;
    }

    .cta-box p {
        font-size: 13px;
        margin-bottom: 22px;
    }

    .cta-button {
        display: inline-flex;
        align-items: center;
        gap: 8px;

        padding: 11px 22px;

        border-radius: 25px;

        background: white;
        color: #f4512a;

        font-size: 12px;
        font-weight: 700;
    }


    /* Responsive */

    @media (max-width: 900px) {

        .about-container,
        .mission-container {
            grid-template-columns: 1fr;
        }

        .feature-grid {
            grid-template-columns: 1fr 1fr;
        }

        .about-content h1 {
            font-size: 40px;
        }
    }

    @media (max-width: 600px) {

        .feature-grid {
            grid-template-columns: 1fr;
        }

        .mission-list {
            grid-template-columns: 1fr;
        }

        .about-content h1 {
            font-size: 32px;
        }

        .about-image img {
            height: 260px;
        }

        .section-heading h2,
        .mission-content h2 {
            font-size: 27px;
        }
    }
</style>
<div class="about-page">


    <!-- ABOUT HERO -->

    <section class="about-hero">

        <div class="about-container">

            <div class="about-content">

                <small>
                    ABOUT CARRENTAL
                </small>

                <h1>
                    Your Journey,
                    <span>Our Priority.</span>
                </h1>

                <p>
                    We provide modern car rental solutions
                    with a focus on comfort, safety, and speed.
                    Our mission is to deliver a premium rental
                    experience for every customer across
                    CarRental.
                </p>

            </div>


            <div class="about-image">

                <img
                    src="{{ asset('images/download.jpg') }}"
                    alt="Car Rental"
                >

                <div class="experience-box">

                    <strong>10+</strong>

                    <span>
                        Years of Experience
                    </span>

                </div>

            </div>

        </div>

    </section>



    <!-- FEATURES -->

    <section class="about-features">

        <div class="about-section-container">

            <div class="section-heading">

                <small>
                    WHY CHOOSE US
                </small>

                <h2>
                    Everything You Need
                    for a Better Journey
                </h2>

                <p>
                    From selecting your vehicle to completing
                    your rental, we make every step simple,
                    transparent, and convenient.
                </p>

            </div>


            <div class="feature-grid">


                <!-- Card 1 -->

                <div class="feature-card">

                    <div class="feature-icon">
                        <i class="fa-solid fa-calendar-check"></i>
                    </div>

                    <h3>
                        Easy Booking Process
                    </h3>

                    <p>
                        Browse vehicles online, choose your
                        dates, select your preferred vehicle,
                        and complete checkout in minutes.
                    </p>

                </div>


                <!-- Card 2 -->

                <div class="feature-card">

                    <div class="feature-icon">
                        <i class="fa-solid fa-car"></i>
                    </div>

                    <h3>
                        Verified Fleet
                    </h3>

                    <p>
                        Every vehicle in our fleet is regularly
                        inspected and maintained to provide a
                        safe and comfortable driving experience.
                    </p>

                </div>


                <!-- Card 3 -->

                <div class="feature-card">

                    <div class="feature-icon">
                        <i class="fa-solid fa-shield-halved"></i>
                    </div>

                    <h3>
                        Safe & Reliable
                    </h3>

                    <p>
                        Your safety is our priority. We maintain
                        high standards for every vehicle and
                        provide reliable rental services.
                    </p>

                </div>

            </div>

        </div>

    </section>



    <!-- MISSION -->

    <section class="mission-section">

        <div class="mission-container">

            <div class="mission-content">

                <small>
                    OUR MISSION
                </small>

                <h2>
                    Making Every Rental
                    Simple & Stress-Free
                </h2>

                <p>
                    Whether you're travelling for business,
                    planning a family vacation, or simply
                    need a vehicle for a few days, CarRental
                    gives you the flexibility and confidence
                    to travel your way.
                </p>


                <div class="mission-list">


                    <div class="mission-item">

                        <div class="mission-icon">
                            <i class="fa-solid fa-check"></i>
                        </div>

                        <div>
                            <h4>
                                Transparent Pricing
                            </h4>

                            <span>
                                No unnecessary surprises.
                            </span>
                        </div>

                    </div>


                    <div class="mission-item">

                        <div class="mission-icon">
                            <i class="fa-solid fa-clock"></i>
                        </div>

                        <div>
                            <h4>
                                Flexible Rentals
                            </h4>

                            <span>
                                Rent according to your needs.
                            </span>
                        </div>

                    </div>


                    <div class="mission-item">

                        <div class="mission-icon">
                            <i class="fa-solid fa-headset"></i>
                        </div>

                        <div>
                            <h4>
                                Customer Support
                            </h4>

                            <span>
                                We're here when you need us.
                            </span>
                        </div>

                    </div>


                    <div class="mission-item">

                        <div class="mission-icon">
                            <i class="fa-solid fa-bolt"></i>
                        </div>

                        <div>
                            <h4>
                                Quick Checkout
                            </h4>

                            <span>
                                Get on the road faster.
                            </span>
                        </div>

                    </div>

                </div>

            </div>


            <div>

                <div class="feature-card"
                     style="background:#292929; border-color:#3a3a3a;">

                    <div class="feature-icon">
                        <i class="fa-solid fa-route"></i>
                    </div>

                    <h3 style="color:white;">
                        Your Journey Starts Here
                    </h3>

                    <p style="color:#aaa;">
                        Discover reliable vehicles, flexible
                        rental options, and a booking experience
                        designed around you.
                    </p>

                </div>

            </div>

        </div>

    </section>



    <!-- CTA -->

    <section class="about-cta">

        <div class="cta-box">

            <h2>
                Ready to Start Your Journey?
            </h2>

            <p>
                Find the perfect vehicle and book your
                next trip today.
            </p>

            <a href="#" class="cta-button">

                Browse Vehicles

                <i class="fa-solid fa-arrow-right"></i>

            </a>

        </div>

    </section>


</div>
@include('components.footer')   