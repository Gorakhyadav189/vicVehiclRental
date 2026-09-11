@include('components.header')

@section('title', 'Blog | CarRental')


<style>

    .blog-page {
        font-family: 'Poppins', sans-serif;
        color: #202020;
    }


    /* HERO */

    .blog-hero {
        width: 100%;
        height: 150px;

        background:
            linear-gradient(
                rgba(22, 60, 72, .65),
                rgba(22, 60, 72, .65)
            ),
            url('{{ asset('images/about-car.jpg') }}');

        background-size: cover;
        background-position: center;

        display: flex;
        align-items: center;
        justify-content: center;

        text-align: center;
    }

    .blog-hero-content small {
        color: #f4512a;
        font-size: 10px;
        font-weight: 700;
    }

    .blog-hero h1 {
        color: white;
        font-size: 34px;
        margin: 4px 0;
    }

    .blog-hero p {
        color: #eee;
        font-size: 10px;
    }


    /* MAIN */

    .blog-container {
        width: 90%;
        max-width: 1000px;
        margin: auto;
        padding: 30px 0 80px;
    }


    /* FEATURED */

    .featured-post {
        display: grid;
        grid-template-columns: 1fr 1fr;

        border: 1px solid #eee;
        border-radius: 8px;

        overflow: hidden;

        box-shadow: 0 5px 20px rgba(0,0,0,.06);

        margin-bottom: 35px;
    }

    .featured-image {
        height: 280px;
    }

    .featured-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .featured-content {
        padding: 30px;
    }

    .category {
        display: inline-block;

        background: #fff0eb;
        color: #f4512a;

        padding: 5px 10px;

        border-radius: 15px;

        font-size: 9px;
        font-weight: 600;

        margin-bottom: 15px;
    }

    .featured-content h2 {
        font-size: 23px;
        line-height: 1.35;
        margin-bottom: 12px;
    }

    .featured-content p {
        color: #777;
        font-size: 11px;
        line-height: 1.7;
    }

    .read-more {
        display: inline-block;

        color: #f4512a;

        font-size: 10px;
        font-weight: 600;

        margin-top: 20px;
    }


    /* LATEST */

    .latest-title {
        margin-bottom: 20px;
    }

    .latest-title h2 {
        font-size: 22px;
    }

    .latest-title p {
        color: #999;
        font-size: 10px;
    }


    .blog-grid {
        display: grid;

        grid-template-columns:
            repeat(3, 1fr);

        gap: 20px;
    }


    .blog-card {
        border: 1px solid #eee;
        border-radius: 8px;

        overflow: hidden;

        transition: .3s;

        background: white;
    }

    .blog-card:hover {
        transform: translateY(-5px);

        box-shadow:
            0 12px 30px rgba(0,0,0,.08);
    }


    .blog-card-image {
        height: 155px;
    }

    .blog-card-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }


    .blog-card-content {
        padding: 17px;
    }

    .blog-card h3 {
        font-size: 14px;
        line-height: 1.4;
        margin-bottom: 8px;
    }

    .blog-card p {
        color: #777;
        font-size: 10px;
        line-height: 1.6;
    }

    .blog-card .read-more {
        margin-top: 10px;
    }


    @media(max-width: 850px) {

        .featured-post {
            grid-template-columns: 1fr;
        }

        .blog-grid {
            grid-template-columns: 1fr 1fr;
        }

    }


    @media(max-width: 600px) {

        .blog-grid {
            grid-template-columns: 1fr;
        }

        .featured-image {
            height: 220px;
        }

    }

</style>


<div class="blog-page">


    <!-- HERO -->

    <section class="blog-hero">

        <div class="blog-hero-content">

            <small>
                INSIGHTS & STORIES
            </small>

            <h1>
                Our Blog
            </h1>

            <p>
                Practical rental advice, travel inspiration,
                and vehicle tips.
            </p>

        </div>

    </section>


    <!-- BLOG -->

    <main class="blog-container">


        <!-- FEATURED -->

        <article class="featured-post">


            <div class="featured-image">

                <img
                    src="{{ asset('images/blog-img1.webp') }}"
                    alt="Travel"
                >

            </div>


            <div class="featured-content">

                <span class="category">
                    TRAVEL GUIDE
                </span>

                <h2>
                    How to Choose the Right Rental
                    Car for Your Trip
                </h2>

                <p>
                    From city drives to family road trips,
                    learn how to select the perfect rental
                    vehicle for your journey.
                </p>

                <a href="#" class="read-more">
                    Read Article →
                </a>

            </div>

        </article>



        <!-- LATEST -->

        <div class="latest-title">

            <h2>
                Latest Articles
            </h2>

            <p>
                Discover useful tips and travel inspiration.
            </p>

        </div>



        <div class="blog-grid">


            <!-- CARD 1 -->

            <article class="blog-card">

                <div class="blog-card-image">

                    <img
                        src="{{ asset('images/blog-img1.webp') }}"
                        alt="Airport Pickup"
                    >

                </div>

                <div class="blog-card-content">

                    <span class="category">
                        TRAVEL TIPS
                    </span>

                    <h3>
                        Airport Pickup Tips for a Smooth Start
                    </h3>

                    <p>
                        Make your airport car rental
                        experience simple and stress-free.
                    </p>

                    <a href="#" class="read-more">
                        Read Article →
                    </a>

                </div>

            </article>



            <!-- CARD 2 -->

            <article class="blog-card">

                <div class="blog-card-image">

                    <img
                        src="{{ asset('images/blog-img1.webp') }}"
                        alt="Weekend Getaway"
                    >

                </div>

                <div class="blog-card-content">

                    <span class="category">
                        TRAVEL GUIDE
                    </span>

                    <h3>
                        Weekend Getaway Ideas Near Top Rental Cities
                    </h3>

                    <p>
                        Explore some of the best destinations
                        for your next weekend adventure.
                    </p>

                    <a href="#" class="read-more">
                        Read Article →
                    </a>

                </div>

                </article>



            <!-- CARD 3 -->

            <article class="blog-card">

                <div class="blog-card-image">

                    <img
                        src="{{ asset('images/blog-img1.webp') }}"
                        alt="Rental Tips"
                    >

                </div>

                <div class="blog-card-content">

                    <span class="category">
                        CAR RENTAL
                    </span>

                    <h3>
                        Things to Check Before Renting a Car
                    </h3>

                    <p>
                        A simple checklist to make sure
                        you're ready before picking up your car.
                    </p>

                    <a href="#" class="read-more">
                        Read Article →
                    </a>

                </div>

            </article>


        </div>

    </main>

</div>

