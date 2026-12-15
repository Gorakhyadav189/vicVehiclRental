<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password | Car Rental</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body>
    @include('components.header')

    <main class="auth-page">
        <div class="breadcrumb"><a href="{{ route('login') }}">Sign In</a> <span>/</span> Forgot Password</div>
        <div class="auth-container">
            <div class="auth-left login-left">
                <div class="auth-left-content">
                    <div class="welcome-badge"><i class="fa-solid fa-lock"></i> ACCOUNT RECOVERY</div>
                    <h1>Get Back<br><span>On The Road.</span></h1>
                    <p>Request a secure link to reset your account password.</p>
                </div>
            </div>

            <div class="auth-right">
                <div class="auth-heading">
                    <div class="auth-heading-icon"><i class="fa-solid fa-envelope"></i></div>
                    <div>
                        <h2>Forgot Password</h2>
                        <p>Enter your account email and we will send a reset link.</p>
                    </div>
                </div>

                @if(session('status'))
                    <div class="auth-message success">{{ session('status') }}</div>
                @endif

                @error('email')
                    <div class="auth-message error">{{ $message }}</div>
                @enderror

                <form method="POST" action="{{ route('password.email') }}">
                    @csrf
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <div class="input-wrapper">
                            <i class="fa-solid fa-envelope input-icon"></i>
                            <input
                                id="email"
                                type="email"
                                name="email"
                                class="form-control has-icon @error('email') input-error @enderror"
                                value="{{ old('email') }}"
                                placeholder="you@email.com"
                                autocomplete="email"
                                required
                                autofocus
                            >
                        </div>
                    </div>
                    <button class="auth-submit" type="submit">
                        <i class="fa-solid fa-paper-plane"></i>
                        Send Reset Link
                    </button>
                </form>

                <div class="auth-bottom-text">
                    Remember your password?
                    <a href="{{ route('login') }}">Sign In</a>
                </div>
            </div>
        </div>
    </main>

    @include('components.footer')
</body>
</html>
