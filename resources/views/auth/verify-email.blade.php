<!DOCTYPE html>
<html>
<head>
    <title>Verify Email</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="stylesheet" href="{{ asset('css/authentication.css') }}">
</head>
<body>
    <div class="screen">
        <div class="auth-box verify-email-box">
            <h1>Verify your email</h1>
            <p class="auth-copy">Send a six-digit code to <strong>{{ auth()->user()->email }}</strong>, then enter it below to verify your account.</p>

            @if (session('status') === 'verification-code-sent')
                <div class="status">Your verification code has been sent.</div>
            @endif

            @if ($errors->any())
                <div class="error">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('verification.send') }}" class="verify-send-form">
                @csrf
                <button type="submit" class="button">Send Code</button>
            </form>

            <form method="POST" action="{{ route('verification.verify') }}" class="verify-code-form">
                @csrf
                <label for="code">Verification Code</label>
                <input id="code" class="verification-code-input" name="code" type="text" inputmode="numeric" autocomplete="one-time-code"
                    maxlength="6" pattern="[0-9]{6}" placeholder="Enter 6-digit code" required autofocus>
                <button type="submit" class="button">Verify Email</button>
            </form>

            <form method="POST" action="{{ route('logout') }}" class="verify-logout-form">
                @csrf
                <button type="submit" class="secondary-button verify-logout">Log Out</button>
            </form>
        </div>
    </div>
</body>
</html>
