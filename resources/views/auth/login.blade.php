<!DOCTYPE html>
<html>

<head>
    <title>HealthClick Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="stylesheet" href="{{ asset('css/authentication.css') }}">
    <link rel="stylesheet" href="{{ asset('css/password-controls.css') }}">
</head>

<body>
    <div class="screen">
        <div class="auth-box">
            <h1>HEALTHCLICK</h1>

            @if (session('status'))
                <div class="status">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="error">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <label>
                    Email
                </label>

                <input type="email" name="email" value="{{ old('email') }}" autocomplete="username" required>

                <label>
                    Password
                </label>

                <div class="password-field">
                    <input id="password" type="password" name="password" autocomplete="current-password" required>
                    <x-password-toggle target="password" />
                </div>

                <div class="forgot">
                    <a href="{{ route('password.request') }}">
                        Forgot Password?
                    </a>
                </div>

                <button type="submit" class="button">
                    Login
                </button>

                <p>
                    Don't have an account?
                    <a href="{{ route('register') }}">
                        Sign up here
                    </a>
                </p>
            </form>
        </div>
    </div>
    <script src="{{ asset('js/password-checklist.js') }}"></script>
</body>
</html>
