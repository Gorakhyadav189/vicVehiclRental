<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password | Car Rental</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body>
    @include('components.header')

    <main class="auth-page">
        <div class="breadcrumb"><a href="{{ route('login') }}">Sign In</a> <span>/</span> Reset Password</div>
        <div class="auth-container">
            <div class="auth-left register-left">
                <div class="auth-left-content">
                    <div class="welcome-badge"><i class="fa-solid fa-shield-halved"></i> SECURE YOUR ACCOUNT</div>
                    <h1>Choose A<br><span>New Password.</span></h1>
                    <p>Use a strong password that you have not used before.</p>
                </div>
            </div>

            <div class="auth-right">
                <div class="auth-heading">
                    <div class="auth-heading-icon"><i class="fa-solid fa-key"></i></div>
                    <div>
                        <h2>Reset Password</h2>
                        <p>Enter your email and choose a new password.</p>
                    </div>
                </div>

                @if($errors->any())
                    <div class="auth-message error">
                        @foreach($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('password.update') }}">
                    @csrf
                    <input type="hidden" name="token" value="{{ $token }}">

                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            class="form-control @error('email') input-error @enderror"
                            value="{{ old('email', $email) }}"
                            autocomplete="email"
                            required
                            autofocus
                        >
                    </div>

                    <div class="form-group">
                        <label for="password">New Password</label>
                        <input
                            id="password"
                            type="password"
                            name="password"
                            class="form-control @error('password') input-error @enderror"
                            autocomplete="new-password"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation">Confirm New Password</label>
                        <input
                            id="password_confirmation"
                            type="password"
                            name="password_confirmation"
                            class="form-control"
                            autocomplete="new-password"
                            required
                        >
                    </div>

                    <button class="auth-submit" type="submit">
                        <i class="fa-solid fa-check"></i>
                        Reset Password
                    </button>
                </form>

                <div class="auth-bottom-text">
                    <a href="{{ route('login') }}">Return to Sign In</a>
                </div>
            </div>
        </div>
    </main>

    @include('components.footer')
</body>
</html>
