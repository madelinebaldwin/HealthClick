<!DOCTYPE html>
<html>

<head>
    <title>Create Account</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="stylesheet" href="{{ asset('css/authentication.css') }}">
    <link rel="stylesheet" href="{{ asset('css/password-controls.css') }}">
</head>

<body>
    <div class="screen">
        <div class="auth-box register">
            <h1>
                Create Account
            </h1>

            @if ($errors->any())
                <div class="error">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <label>
                    Name
                </label>

                <input type="text" name="name" value="{{ old('name') }}" autocomplete="name" required>

                <label>
                    Email
                </label>

                <input type="email" name="email" value="{{ old('email') }}" autocomplete="email" required>


                <label>
                    Password
                </label>
                <div class="password-field">
                    <input id="password" type="password" name="password" autocomplete="new-password" minlength="8"
                        aria-describedby="password-rules" required>
                    <x-password-toggle target="password" />
                </div>
                <x-password-rules />

                <label>
                    Confirm Password
                </label>
                <div class="password-field">
                    <input id="password_confirmation" type="password" name="password_confirmation"
                        autocomplete="new-password" minlength="8" required>
                    <x-password-toggle target="password_confirmation" />
                </div>

                <div class="buttons">

                    <a href="{{ route('home') }}" class="secondary-button">
                        Back
                    </a>

                    <button type="submit" class="button">
                        Done
                    </button>
                </div>
            </form>
        </div>
    </div>
    <script src="{{ asset('js/password-checklist.js') }}"></script>
</body>

</html>
