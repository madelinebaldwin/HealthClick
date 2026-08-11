<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>
        HealthClick
    </title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    @stack('styles')
</head>

<body>
    @auth
        @if (auth()->user()->role)
            <div class="dashboard-shell">
                <aside class="dashboard-sidebar">
                    @include('dashboard.partials.navigation')
                    <div class="dashboard-actions">
                        <a href="{{ route('profile.edit') }}">Profile</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit">Logout</button>
                        </form>
                    </div>
                </aside>

                <main class="dashboard-main">
                    @yield('content')
                </main>
            </div>
        @else
            <div class="dashboard-topbar">
                @include('dashboard.partials.navigation')
                <div class="dashboard-actions">
                    <a href="{{ route('profile.edit') }}">Profile</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit">Logout</button>
                    </form>
                </div>
            </div>

            <main>
                @yield('content')
            </main>
        @endif
    @else
        <main>
            @yield('content')
        </main>
    @endauth

    <script src="{{ asset('js/password-checklist.js') }}"></script>
</body>
</html>
