<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title>Car Rental - Home</title>

        <!-- Google Font -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap"
            rel="stylesheet">

        <!-- Font Awesome -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
        <link rel="stylesheet" href="{{ asset('css/home.css') }}">


    </head>

    <body>

    </body>
    <header class="header">

        <div class="container navbar">

            <!-- Logo -->
            <a href="{{ url('/') }}" class="logo">

                <!-- Put your logo here -->
                <img src="{{ asset('images/logo.png') }}" alt="Car Rental">

            </a>


            <!-- Navigation -->
            <nav class="nav-menu">

                <a href="{{ url('/') }}" class="active">
                    Home
                </a>

                <a href="{{ url('/about') }}">
                    About Us
                </a>

                <a href="{{ url('/cars') }}">
                    Cars
                </a>

                <a href="{{ url('/services') }}">
                    Services
                </a>

                <a href="{{ url('/blog') }}">
                    Blog
                </a>

                <a href="{{ url('/contact') }}">
                    Contact Us
                </a>

            </nav>


            <!-- Login / Register -->
            <div class="nav-buttons">

                @guest
                    {{-- Show only when user is NOT logged in --}}

                    <a href="{{ url('/login') }}" class="login-btn">
                        <i class="fas fa-sign-in-alt"></i>
                        Login
                    </a>

                    <a href="{{ url('/register') }}" class="register-btn">
                        <i class="fas fa-user"></i>
                        Register
                    </a>
                @endguest

                @auth
                    {{-- Show only when user IS logged in --}}
                    <a href="{{ route('profile', ['id' => Auth::id()]) }}" class="welcome-user">
                        <i class="fas fa-user-circle"></i>
                        {{ Auth::user()->first_name }}
                    </a>
                    <form action="{{ url('/logout') }}" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit" class="logout-btn">
                            <i class="fas fa-sign-out-alt"></i>
                            Logout
                        </button>
                    </form>
                @endauth

            </div>


            <!-- Mobile -->
            <div class="mobile-menu">

                <i class="fa-solid fa-bars"></i>

            </div>

        </div>

    </header>