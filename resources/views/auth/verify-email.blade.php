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
            <p class="auth-copy">Send a six-digit code to {{ auth()->user()->email }}, then enter it below to verify your account.</p>

            @if (session('status') === 'verification-code-sent')
                <div class="status">Your verification code has been sent.</div>
            @endif

            @if ($errors->any())
                <div class="error">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button type="submit" class="blue-btn">Send Code</button>
            </form>

            <form method="POST" action="{{ route('verification.verify') }}">
                @csrf
                <label for="code">Verification Code</label>
                <input id="code" name="code" type="text" inputmode="numeric" autocomplete="one-time-code"
                    maxlength="6" pattern="[0-9]{6}" placeholder="Enter 6-digit code" required autofocus>
                <button type="submit" class="done">Verify Email</button>
            </form>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="back verify-logout">Log Out</button>
            </form>
        </div>
    </div>
</body>
</html>
