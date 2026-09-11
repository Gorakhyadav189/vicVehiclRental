@include('components.header')

@section('title', 'Contact Us | CarRental')


<style>
    .contact-page {
        font-family: 'Poppins', sans-serif;
        color: #202020;
        background: #fff;
    }

    /* HERO */

    .contact-hero {
        width: 94%;
        max-width: 1300px;
        height: 170px;
        margin: 0 auto 50px;

        border-radius: 0 0 30px 30px;

        background:
            linear-gradient(
                rgba(18, 53, 67, 0.65),
                rgba(18, 53, 67, 0.65)
            ),
            url('{{ asset('images/about-car.jpg') }}');

        background-size: cover;
        background-position: center;

        display: flex;
        align-items: center;
        justify-content: center;
    }

    .contact-hero h1 {
        color: white;
        font-size: 38px;
        font-weight: 700;
    }


    /* CONTACT SECTION */

    .contact-section {
        width: 90%;
        max-width: 1150px;
        margin: auto;
        padding-bottom: 80px;

        display: grid;
        grid-template-columns: 360px 1fr;
        gap: 45px;
        align-items: start;
    }


    /* MAP */

    .map-box {
        height: 450px;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 8px 30px rgba(0,0,0,0.08);
    }

    .map-box iframe {
        width: 100%;
        height: 100%;
        border: 0;
    }


    /* FORM */

    .contact-form h2 {
        font-size: 35px;
        line-height: 1.2;
        margin-bottom: 28px;
    }

    .contact-form h2 span {
        color: #f4512a;
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 24px;
        margin-bottom: 20px;
    }

    .form-group {
        display: flex;
        flex-direction: column;
    }

    .form-group label {
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .form-group label::before {
        content: "";
        display: inline-block;
        width: 13px;
        height: 13px;
        background: #f4512a;
        border-radius: 50%;
        margin-right: 6px;
    }

    .form-group input,
    .form-group textarea {
        width: 100%;
        border: 1px solid #ddd;
        border-radius: 7px;
        padding: 14px;
        outline: none;
        font-family: inherit;
        font-size: 13px;
        transition: .3s;
    }

    .form-group input {
        height: 50px;
    }

    .form-group textarea {
        height: 145px;
        resize: none;
    }

    .form-group input:focus,
    .form-group textarea:focus {
        border-color: #f4512a;
        box-shadow: 0 0 0 3px rgba(244,81,42,.08);
    }

    .submit-btn {
        margin-top: 22px;

        border: none;
        border-radius: 25px;

        background: #f4512a;
        color: white;

        padding: 13px 30px;

        font-size: 13px;
        font-weight: 600;

        cursor: pointer;
        transition: .3s;
    }

    .submit-btn:hover {
        background: #d93f1d;
        transform: translateY(-2px);
    }


    /* CONTACT INFO */

    .contact-info {
        width: 90%;
        max-width: 1150px;
        margin: 0 auto 80px;

        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
    }

    .info-card {
        border: 1px solid #eee;
        border-radius: 12px;
        padding: 25px;
        text-align: center;
    }

    .info-icon {
        width: 45px;
        height: 45px;
        background: #fff0eb;
        color: #f4512a;
        border-radius: 50%;

        display: flex;
        align-items: center;
        justify-content: center;

        margin: 0 auto 12px;
    }

    .info-card h3 {
        font-size: 15px;
        margin-bottom: 7px;
    }

    .info-card p {
        color: #777;
        font-size: 12px;
    }


    @media(max-width: 800px) {

        .contact-section {
            grid-template-columns: 1fr;
        }

        .contact-info {
            grid-template-columns: 1fr;
        }

    }

    @media(max-width: 600px) {

        .contact-hero {
            height: 130px;
        }

        .contact-hero h1 {
            font-size: 30px;
        }

        .form-row {
            grid-template-columns: 1fr;
        }

        .contact-form h2 {
            font-size: 28px;
        }
    }

</style>


<div class="contact-page">


    <!-- HERO -->

    <section class="contact-hero">

        <h1>
            Contact Us
        </h1>

    </section>


    <!-- CONTACT -->

    <section class="contact-section">


        <!-- MAP -->

        <div class="map-box">

            <iframe
                src="https://www.google.com/maps?q=Islamabad%20Pakistan&output=embed"
                loading="lazy">
            </iframe>

        </div>


        <!-- FORM -->

        <div class="contact-form">

            <h2>
                Reach & Get In Touch
                <span>With Us!</span>
            </h2>


            <form action="#" method="POST">

                @csrf


                <div class="form-row">

                    <div class="form-group">

                        <label>
                            Full Name
                        </label>

                        <input
                            type="text"
                            name="name"
                            placeholder="Enter your name"
                        >

                    </div>


                    <div class="form-group">

                        <label>
                            Email Address
                        </label>

                        <input
                            type="email"
                            name="email"
                            placeholder="Enter your email"
                        >

                    </div>

                </div>


                <div class="form-row">

                    <div class="form-group">

                        <label>
                            Phone Number
                        </label>

                        <input
                            type="text"
                            name="phone"
                            placeholder="Enter phone number"
                        >

                    </div>


                    <div class="form-group">

                        <label>
                            Subject
                        </label>

                        <input
                            type="text"
                            name="subject"
                            placeholder="Enter subject"
                        >

                    </div>

                </div>


                <div class="form-group">

                    <label>
                        Your Message
                    </label>

                    <textarea
                        name="message"
                        placeholder="Write your message..."
                    ></textarea>

                </div>


                <button
                    type="submit"
                    class="submit-btn"
                >
                    Send Message
                    <i class="fa-solid fa-arrow-right"></i>
                </button>

            </form>

        </div>

    </section>


    <!-- CONTACT INFO -->

    <section class="contact-info">


        <div class="info-card">

            <div class="info-icon">
                <i class="fa-solid fa-location-dot"></i>
            </div>

            <h3>
                Our Location
            </h3>

            <p>
                Islamabad, Pakistan
            </p>

        </div>


        <div class="info-card">

            <div class="info-icon">
                <i class="fa-solid fa-phone"></i>
            </div>

            <h3>
                Call Us
            </h3>

            <p>
                +92 302 6198713
            </p>

        </div>


        <div class="info-card">

            <div class="info-icon">
                <i class="fa-solid fa-envelope"></i>
            </div>

            <h3>
                Email Us
            </h3>

            <p>
                sharjl.hz@gmail.com
            </p>

        </div>


    </section>

</div>
@include('components.footer')

