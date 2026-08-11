<!DOCTYPE html>

<html>

<head>

    <title>Appointment Confirmation</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    <link rel="stylesheet" href="{{ asset('css/appointment-booking.css') }}">

</head>

<body>

    <div class="wrapper">

        <header>

            <h2>HEALTHCLICK</h2>

        </header>

        <div class="content">

            <!-- LEFT -->

            <div class="sidebar">

                <h3>Book Your Consultation</h3>

                <div class="step">
                    <span>1</span>
                    Pre-Appointment Terms
                </div>

                <div class="step">
                    <span>2</span>
                    Personal Information
                </div>

                <div class="step">
                    <span>3</span>
                    Date & Time
                </div>

                <div class="step">
                    <span>4</span>
                    Doctor & Consultation
                </div>

                <div class="step active">
                    <span>5</span>
                    Confirmation
                </div>

            </div>





            <!-- RIGHT -->

            <div class="main">

                <h1>

                    Appointment Confirmation

                </h1>

                <p>

                    Please review your appointment details before submitting.

                </p>

                <div class="summary">

                    <table>

                        <tr>

                            <th colspan="2">

                                Patient Information

                            </th>

                        </tr>

                        <tr>

                            <td>First Name</td>

                            <td>{{ $personal['first_name'] }}</td>

                        </tr>

                        <tr>

                            <td>Middle Name</td>

                            <td>{{ $personal['middle_name'] ?? '' }}</td>

                        </tr>

                        <tr>

                            <td>Last Name</td>

                            <td>{{ $personal['last_name'] }}</td>

                        </tr>

                        <tr>

                            <td>Phone Number</td>

                            <td>{{ $personal['phone'] }}</td>

                        </tr>

                        <tr>

                            <td>Email Address</td>

                            <td>{{ $personal['email'] }}</td>

                        </tr>

                        <tr>

                            <td>Remarks</td>

                            <td>{{ $personal['remarks'] ?? '' }}</td>

                        </tr>

                    </table>

                    <br>

                    <table>

                        <tr>

                            <th colspan="2">

                                Appointment Details

                            </th>

                        </tr>

                        <tr>

                            <td>Doctor</td>

                            <td>{{ $selectedDoctor->name }}</td>

                        </tr>

                        <tr>

                            <td>Specialization</td>

                            <td>{{ $selectedDoctor->specialization }}</td>

                        </tr>

                        <tr>

                            <td>Date</td>

                            <td>{{ \App\Models\Appointment::displayDate($schedule['date']) }}</td>

                        </tr>

                        <tr>

                            <td>Time</td>

                            <td>{{ \App\Models\Appointment::displayTime($schedule['time']) }}</td>

                        </tr>

                        <tr>

                            <td>Status</td>

                            <td>

                                Automatically Approved

                            </td>

                        </tr>

                    </table>

                </div>

                <form method="POST" action="{{ route('appointments.confirm') }}">

                    @csrf

                    <div class="buttons">

                        <a href="{{ route('appointments.step4') }}">

                            <button type="button">

                                Back

                            </button>

                        </a>

                        <button type="submit">

                            Confirm Appointment

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</body>

</html>
