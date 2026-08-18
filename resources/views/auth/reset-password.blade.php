<!DOCTYPE html>
<html>

<head>
    <title>Reset Password</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="stylesheet" href="{{ asset('css/authentication.css') }}">
    <link rel="stylesheet" href="{{ asset('css/password-controls.css') }}">
</head>

<body>
    <div class="screen">
        <div class="auth-box">

            <h1>Reset password</h1>

            @if ($errors->any())
                <div class="error">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.store') }}">
                @csrf
                <input type="hidden" name="token" value="{{ $request->route('token') }}">
                <input type="hidden" name="email" value="{{ old('email', $request->query('email')) }}">

                <label for="email">
                    Email
                </label>

                <input id="email" type="email" value="{{ old('email', $request->query('email')) }}"
                    autocomplete="username" readonly>

                <label for="password">
                    New Password
                </label>

                <div class="password-field">
                    <input id="password" type="password" name="password" autocomplete="new-password" minlength="8"
                        aria-describedby="password-rules" required>
                    <x-password-toggle target="password" />
                </div>
                <x-password-rules />

                <label for="password_confirmation">
                    Confirm Password
                </label>

                <div class="password-field">
                    <input id="password_confirmation" type="password" name="password_confirmation"
                        autocomplete="new-password" minlength="8" required>
                    <x-password-toggle target="password_confirmation" />
                </div>

                <div class="buttons">
                    <a href="{{ route('login') }}" class="secondary-button">
                        Back
                    </a>

                    <button type="submit" class="button">
                        Reset
                    </button>
                </div>
            </form>
        </div>
    </div>
    <script src="{{ asset('js/password-checklist.js') }}"></script>
</body>

</html>
