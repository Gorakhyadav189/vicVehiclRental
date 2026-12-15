<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Login | Car Rental</title>


    <!-- Google Font -->

    <link rel="preconnect"
          href="https://fonts.googleapis.com">

    <link rel="preconnect"
          href="https://fonts.gstatic.com"
          crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">


    <!-- Font Awesome -->

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">


    <!-- Auth CSS -->

    <link rel="stylesheet"
          href="{{ asset('css/auth.css') }}">
@include('components.header')
</head>


<body>




<!-- =========================================
     PAGE
========================================= -->





    <!-- Auth Card -->

    <div class="auth-container">


        <!-- =====================================
             LEFT
        ====================================== -->

        <div class="auth-left login-left">

            <div class="auth-left-content">


                <div class="welcome-badge">

                    <i class="fa-solid fa-hand-wave"></i>

                    WELCOME BACK

                </div>


                <h1>
                    Drive More.<br>

                    <span>
                        Worry Less.
                    </span>
                </h1>


                <p>
                    Your premium car rental experience
                    — manage bookings, payments, and
                    exclusive offers in one place.
                </p>



                <!-- Features -->

                <div class="auth-features">


                    <div class="auth-feature">

                        <div class="feature-icon">

                            <i class="fa-solid fa-calendar-check"></i>

                        </div>

                        <div class="feature-text">

                            <h4>
                                Smart Booking
                            </h4>

                            <p>
                                Book your vehicle in seconds
                            </p>

                        </div>

                    </div>



                    <div class="auth-feature">

                        <div class="feature-icon">

                            <i class="fa-solid fa-wallet"></i>

                        </div>

                        <div class="feature-text">

                            <h4>
                                Easy Billing
                            </h4>

                            <p>
                                Transparent and secure payments
                            </p>

                        </div>

                    </div>



                    <div class="auth-feature">

                        <div class="feature-icon">

                            <i class="fa-solid fa-bolt"></i>

                        </div>

                        <div class="feature-text">

                            <h4>
                                Fast Checkout
                            </h4>

                            <p>
                                Quick rental with no hassle
                            </p>

                        </div>

                    </div>


                </div>



                <!-- Stats -->

                <div class="auth-stats">


                    <div class="stat">

                        <strong>
                            500+
                        </strong>

                        <span>
                            Cars
                        </span>

                    </div>


                    <div class="stat">

                        <strong>
                            12k+
                        </strong>

                        <span>
                            Rentals
                        </span>

                    </div>


                    <div class="stat">

                        <strong>
                            4.9
                        </strong>

                        <span>
                            Rating
                        </span>

                    </div>


                </div>

            </div>

        </div>



        <!-- =====================================
             RIGHT
        ====================================== -->

        <div class="auth-right">


            <div class="auth-heading">

                <div class="auth-heading-icon">

                    <i class="fa-solid fa-right-to-bracket"></i>

                </div>

                <div>

                    <h2>
                        Sign In
                    </h2>

                    <p>
                        Enter your credentials to access your account.
                    </p>

                </div>

            </div>

            @if(session('success') || session('status'))
                <div class="auth-message success">
                    {{ session('success') ?? session('status') }}
                </div>
            @endif


            <!-- Login Form -->

            <form
                method="POST"
                action="{{ url('login') }}"
            >

                @csrf


                <!-- Email -->

                <div class="form-group">

                    <label>
                        Email Address
                    </label>

                    <div class="input-wrapper">

                        <i class="fa-solid fa-envelope input-icon"></i>

                        <input
                            type="email"
                            name="email"
                            class="form-control has-icon @error('email') input-error @enderror"
                            placeholder="you@email.com"
                            value="{{ old('email') }}"
                            required
                        >

                    </div>


                    @error('email')

                        <div class="error-message">
                            {{ $message }}
                        </div>

                    @enderror

                </div>



                <!-- Password -->

                <div class="form-group">

                    <label>
                        Password
                    </label>

                    <div class="input-wrapper">

                        <i class="fa-solid fa-lock input-icon"></i>

                        <input
                            type="password"
                            name="password"
                            id="loginPassword"
                            class="form-control has-icon @error('password') input-error @enderror"
                            placeholder="Enter your password"
                            required
                        >

                        <i
                            class="fa-solid fa-eye password-toggle"
                            onclick="togglePassword('loginPassword', this)"
                        ></i>

                    </div>


                    @error('password')

                        <div class="error-message">
                            {{ $message }}
                        </div>

                    @enderror

                </div>



                <!-- Options -->

                <div class="form-options">


                    <label class="remember">

                        <input
                            type="checkbox"
                            name="remember"
                        >

                        Remember me

                    </label>


                    <a href="{{ route('password.request') }}"
                       class="forgot">

                        Forgot password?

                    </a>


                </div>



                <!-- Submit -->

                <button
                    type="submit"
                    class="auth-submit"
                >

                    <i class="fa-solid fa-arrow-right"></i>

                    Sign In

                </button>


            </form>



            <!-- Register -->

            <div class="auth-bottom-text">

                Don't have an account?

                <a href="{{ url('register') }}">
                    Create an account
                </a>

            </div>

        </div>

    </div>

</main>

@include('components.footer')

<script>

function togglePassword(inputId, icon)
{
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