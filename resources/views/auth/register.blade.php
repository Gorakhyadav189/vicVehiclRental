<!DOCTYPE html>
<html lang="en">

    <head>

        <meta charset="UTF-8">

        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title>Register | Car Rental</title>


        <!-- Google Font -->

        <link rel="preconnect" href="https://fonts.googleapis.com">

        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap"
            rel="stylesheet">


        <!-- Font Awesome -->

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">


        <!-- CSS -->
        @include('components.header')

        <link rel="stylesheet" href="{{ asset('css/auth.css') }}">

    </head>


    <body>





        <!-- =========================================
     PAGE
========================================= -->

        <main class="auth-page">


            <!-- Breadcrumb -->

            <div class="breadcrumb">



                <span>
                    /
                </span>

                Register

            </div>



            <!-- Card -->

            <div class="auth-container">


                <!-- =====================================
             LEFT PANEL
        ====================================== -->

                <div class="auth-left register-left">

                    <div class="auth-left-content">


                        <div class="welcome-badge">

                            <i class="fa-solid fa-car"></i>

                            JOIN OUR COMMUNITY

                        </div>


                        <h1>

                            Start Your

                            <span>
                                Journey Today.
                            </span>

                        </h1>


                        <p>
                            Create your account and unlock premium
                            vehicles for business trips, family travel,
                            and weekend getaways.
                        </p>



                        <!-- Features -->

                        <div class="auth-features">


                            <div class="auth-feature">

                                <div class="feature-icon">

                                    <i class="fa-solid fa-calendar-check"></i>

                                </div>

                                <div class="feature-text">

                                    <h4>
                                        Fast Booking
                                    </h4>

                                    <p>
                                        Reserve your ride in a few steps
                                    </p>

                                </div>

                            </div>



                            <div class="auth-feature">

                                <div class="feature-icon">

                                    <i class="fa-solid fa-car"></i>

                                </div>

                                <div class="feature-text">

                                    <h4>
                                        Wide Fleet
                                    </h4>

                                    <p>
                                        Choose from multiple vehicle options
                                    </p>

                                </div>

                            </div>



                            <div class="auth-feature">

                                <div class="feature-icon">

                                    <i class="fa-solid fa-shield-halved"></i>

                                </div>

                                <div class="feature-text">

                                    <h4>
                                        Secure Account
                                    </h4>

                                    <p>
                                        Manage bookings and payments securely
                                    </p>

                                </div>

                            </div>


                        </div>



                        <!-- Stats -->

                        <div class="auth-stats">


                            <div class="stat">

                                <strong>
                                    200+
                                </strong>

                                <span>
                                    Vehicles
                                </span>

                            </div>


                            <div class="stat">

                                <strong>
                                    50+
                                </strong>

                                <span>
                                    Cities
                                </span>

                            </div>


                            <div class="stat">

                                <strong>
                                    24/7
                                </strong>

                                <span>
                                    Support
                                </span>

                            </div>


                        </div>

                    </div>

                </div>



                <!-- =====================================
             RIGHT FORM
        ====================================== -->

                <div class="auth-right">


                    <div class="auth-heading">

                        <div class="auth-heading-icon">

                            <i class="fa-solid fa-user-plus"></i>

                        </div>

                        <div>

                            <h2>
                                Create Account
                            </h2>

                            <p>
                                Sign up to book cars and manage your rentals.
                            </p>

                        </div>

                    </div>

                    @if($errors->any())
                        <div class="auth-message error">
                            @foreach($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                        </div>
                    @endif


                    <!-- Register Form -->

                    <form method="POST" action="{{ url('register') }}">

                        @csrf


                        <!-- First / Last Name -->

                        <div class="form-row">


                            <div class="form-group">

                                <label>
                                    First Name
                                </label>

                                <div class="input-wrapper">

                                    <i class="fa-solid fa-user input-icon"></i>

                                    <input type="text" name="first_name" class="form-control has-icon"
                                        placeholder="First name" value="{{ old('first_name') }}" required>

                                </div>

                            </div>



                            <div class="form-group">

                                <label>
                                    Last Name
                                </label>

                                <div class="input-wrapper">

                                    <i class="fa-solid fa-user input-icon"></i>

                                    <input type="text" name="last_name" class="form-control has-icon"
                                        placeholder="Last name" value="{{ old('last_name') }}" required>

                                </div>

                            </div>


                        </div>


         
                        <!-- Email -->

                        <div class="form-group">

                            <label>
                                Email Address
                            </label>

                            <div class="input-wrapper">

                                <i class="fa-solid fa-envelope input-icon"></i>

                                <input type="email" name="email"
                                    class="form-control has-icon @error('email') input-error @enderror"
                                    placeholder="you@email.com" value="{{ old('email') }}" required>

                            </div>


                            @error('email')

                                <div class="error-message">
                                    {{ $message }}
                                </div>

                            @enderror

                        </div>



                        <!-- Phone -->

                        <div class="form-group">

                            <label>
                                Phone Number
                            </label>

                            <div class="input-wrapper">

                                <i class="fa-solid fa-phone input-icon"></i>

                                <input type="text" name="phone" class="form-control has-icon"
                                    placeholder="+1 234 567 7890" value="{{ old('phone') }}" required>

                            </div>

                        </div>



                        <!-- Password -->

                        <div class="form-row">


                            <div class="form-group">

                                <label>
                                    Password
                                </label>

                                <div class="input-wrapper">

                                    <i class="fa-solid fa-lock input-icon"></i>

                                    <input type="password" name="password" id="registerPassword"
                                        class="form-control has-icon" placeholder="Password" required>

                                    <i class="fa-solid fa-eye password-toggle"
                                        onclick="togglePassword('registerPassword', this)"></i>

                                </div>

                            </div>



                            <div class="form-group">

                                <label>
                                    Confirm Password
                                </label>

                                <div class="input-wrapper">

                                    <i class="fa-solid fa-lock input-icon"></i>

                                    <input type="password" name="password_confirmation" id="confirmPassword"
                                        class="form-control has-icon" placeholder="Confirm password" required>

                                    <i class="fa-solid fa-eye password-toggle"
                                        onclick="togglePassword('confirmPassword', this)"></i>

                                </div>

                            </div>


                        </div>



                        <!-- Terms -->

                        <label class="terms">

                            <input type="checkbox" name="terms" required>

                            I agree to the

                            <a href="#">
                                Terms of Use
                            </a>

                            and

                            <a href="#">
                                Privacy Policy
                            </a>

                        </label>



                        <!-- Submit -->

                        <button type="submit" class="auth-submit">

                            <i class="fa-solid fa-arrow-right"></i>

                            Create Account

                        </button>


                    </form>



                    <!-- Login -->

                    <div class="auth-bottom-text">

                        Already have an account?

                        <a href="{{ url('login') }}">
                            Sign In
                        </a>

                    </div>

                </div>

            </div>
        </main>

        @include('components.footer')

        <script>

            function togglePassword(inputId, icon) {
                const input = document.getElementById(inputId);

                if (input.type === 'password') {

                    input.type = 'text';

                    icon.classList.remove('fa-eye');

                    icon.classList.add('fa-eye-slash');

                } else {

                    input.type = 'password';

                    icon.classList.remove('fa-eye-slash');

                    icon.classList.add('fa-eye');

                }
            }

        </script>


    </body>

</html>