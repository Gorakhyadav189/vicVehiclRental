<footer class="footer">

    <div class="container">

        <div class="footer-content">


            <!-- About -->

            <div class="footer-about">

                <a href="{{ url('/') }}" class="footer-logo">

                    <img
                        src="{{ asset('images/logo.png') }}"
                        alt="Car Rental"
                    >

                </a>

                <p>
                    Your trusted vehicle rental partner.
                    Rent cars and bikes at affordable prices
                    with easy online booking.
                </p>

            </div>



            <!-- Quick Links -->

            <div class="footer-column">

                <h3>
                    Quick Links
                </h3>

                <ul>

                    <li>
                        <a href="{{ url('/') }}">
                            Home
                        </a>
                    </li>

                    <li>
                        <a href="{{ url('/cars') }}">
                            Browse Cars
                        </a>
                    </li>

                    <li>
                        <a href="#">
                            About Us
                        </a>
                    </li>

                    <li>
                        <a href="#">
                            Blog
                        </a>
                    </li>

                    <li>
                        <a href="#">
                            Contact Us
                        </a>
                    </li>

                </ul>

            </div>



            <!-- Services -->

            <div class="footer-column">

                <h3>
                    Services
                </h3>

                <ul>

                    <li>
                        <a href="#">
                            Rental Services
                        </a>
                    </li>

                    <li>
                        <a href="#">
                            FAQ
                        </a>
                    </li>

                    <li>
                        <a href="{{ url('/cars') }}">
                            Featured Cars
                        </a>
                    </li>

                    <li>
                        <a href="{{ url('/register') }}">
                            Create Account
                        </a>
                    </li>

                </ul>

            </div>



            <!-- Contact -->

            <div class="footer-column">

                <h3>
                    Contact Us
                </h3>


                <div class="contact-item">

                    <i class="fa-solid fa-location-dot"></i>

                    <span>
                        Mohali, India
                    </span>

                </div>


                <div class="contact-item">

                    <i class="fa-solid fa-phone"></i>

                    <span>
                        8853666012
                    </span>

                </div>


                <div class="contact-item">

                    <i class="fa-solid fa-envelope"></i>

                    <span>
                        sharjl.hz@gmail.com
                    </span>

                </div>

            </div>

        </div>


        <div class="footer-bottom">

            © {{ date('Y') }} Car Rental.
            All Rights Reserved.

        </div>

    </div>

</footer>


</body>
</html>