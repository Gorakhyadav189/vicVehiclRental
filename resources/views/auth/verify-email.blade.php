<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Email | Car Rental</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body>
    @include('components.header')

    <main class="auth-page">
        <div class="breadcrumb"><a href="{{ route('home') }}">Home</a> <span>/</span> Verify Email</div>
        <div class="auth-container">
            <div class="auth-left register-left">
                <div class="auth-left-content">
                    <div class="welcome-badge"><i class="fa-solid fa-envelope-circle-check"></i> ONE LAST STEP</div>
                    <h1>Verify Your<br><span>Email Address.</span></h1>
                    <p>Confirm your email to unlock booking and payment features.</p>
                </div>
            </div>

            <div class="auth-right">
                <div class="auth-heading">
                    <div class="auth-heading-icon"><i class="fa-solid fa-envelope-circle-check"></i></div>
                    <div>
                        <h2>Check Your Email</h2>
                        <p>Open the verification link we sent to your email address.</p>
                    </div>
                </div>

                @if(session('status') || session('success'))
                    <div class="auth-message success">
                        {{ session('status') ?? session('success') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('verification.send') }}">
                    @csrf
                    <button class="auth-submit" type="submit">
                        <i class="fa-solid fa-paper-plane"></i>
                        Resend Verification Email
                    </button>
                </form>

                <div class="auth-bottom-text">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="auth-text-link" type="submit" style="border:0;background:none;cursor:pointer;">
                            Sign out
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </main>

    @include('components.footer')
</body>
</html>
