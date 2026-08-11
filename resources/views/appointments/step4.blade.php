<!DOCTYPE html>
<html>

<head>

    <title>Doctor & Consultation</title>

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

            <!-- LEFT SIDE -->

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

                <div class="step active">
                    <span>4</span>
                    Doctor & Consultation
                </div>

                <div class="step">
                    <span>5</span>
                    Confirmation
                </div>

            </div>



            <!-- RIGHT SIDE -->

            <div class="main">

                <h1>Doctor & Consultation</h1>

                <p>Select a doctor available for your chosen schedule.</p>

                <form method="POST" action="{{ route('appointments.step4.store') }}">

                    @csrf


                    <div class="doctor-grid">

                        @forelse($doctors as $doctor)
                            <label class="doctor-card">

                                <input type="radio" name="doctor_id" value="{{ $doctor->id }}"
                                    @checked(old('doctor_id', session('appointment.doctor.doctor_id')) == $doctor->id)>

                                @if ($doctor->image_url)
                                    <img src="{{ $doctor->image_url }}" alt="{{ $doctor->name }}">
                                @endif


                                <h3>

                                    {{ $doctor->name }}

                                </h3>


                                <p>

                                    {{ $doctor->specialization }}

                                </p>

                                <p class="doctor-email">{{ $doctor->user?->email ?? 'Email unavailable' }}</p>

                            </label>

                        @empty

                            <p>

                                No doctors are available for the selected date and time. Please go back and choose
                                another slot.

                            </p>
                        @endforelse

                    </div>

                    <div class="buttons">

                        <a href="{{ route('appointments.step3') }}">

                            <button type="button">

                                Back

                            </button>

                        </a>


                        <button type="submit">

                            Next

                        </button>

                    </div>


                </form>

            </div>

        </div>

    </div>

</body>

</html>
