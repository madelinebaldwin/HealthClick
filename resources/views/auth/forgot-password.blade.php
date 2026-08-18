<!DOCTYPE html>
<html>

<head>
    <title>Forgot Password</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="stylesheet" href="{{ asset('css/authentication.css') }}">

</head>


<body>
    <div class="screen">
        <div class="auth-box">
            <h1>Forgot password</h1>

            <p class="auth-copy">
                Enter your account email and we will send you a password reset link.
            </p>

            @if (session('status'))
                <div class="status">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->has('email'))
                <div class="error">
                    {{ $errors->first('email') }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}">
                @csrf

                <label for="email">
                    Email
                </label>

                <input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="username"
                    required autofocus>

                <div class="buttons">

                    <a href="{{ route('login') }}" class="secondary-button">
                        Back
                    </a>

                    <button type="submit" class="button">
                        Send link
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
