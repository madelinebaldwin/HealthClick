<!DOCTYPE html>

<html>

<head>

    <title>Appointment Submitted</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    <link rel="stylesheet" href="{{ asset('css/appointment-booking.css') }}">

</head>

<body>

    <div class="wrapper success-wrapper">

        <div class="main success-page">

            <div class="success-box">

                <h1>

                    Appointment Submitted Successfully!

                </h1>

                <p>

                    Thank you for booking your appointment with HealthClick.

                </p>

                <p>

                    Your appointment is approved and confirmed automatically.

                    You can view the confirmed schedule from your dashboard.

                </p>

                <a href="{{ route('patient.dashboard') }}">

                    <button>

                        Return to Dashboard

                    </button>

                </a>

            </div>

        </div>

    </div>

</body>

</html>
