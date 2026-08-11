    <!DOCTYPE html>
    <html>

    <head>
        <title>Book Appointment</title>
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

        <link rel="stylesheet" href="{{ asset('css/appointment-booking.css') }}">
    </head>

    <body>

        <div class="wrapper">

            <header>

                <h2>HEALTH CLICK</h2>

            </header>



            <div class="content">


                <!-- LEFT -->

                <div class="sidebar">

                    <h3>

                        Book Your Consultation

                    </h3>



                    <div class="step active">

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


                    <div class="step">

                        <span>5</span>

                        Confirmation

                    </div>


                </div>





                <!-- RIGHT -->

                <div class="main">


                    <h1>

                        Pre-Appointment Terms

                    </h1>


                    <p>

                        Please read before booking your appointment.

                    </p>



                    <form method="POST" data-autosave="appointment-step1" action="{{ route('appointments.step1.store') }}">


                        @csrf


                        <ul>

                            <li>Provide correct and updated information.</li>

                            <li>Choose your preferred schedule.</li>

                            <li>Your appointment is confirmed only after notification.</li>

                            <li>Reschedule early if you cannot attend.</li>

                            <li>Please arrive 15 minutes before your appointment.</li>

                            <li>Late arrivals may require rescheduling.</li>

                            <li>Doctor schedules may change.</li>

                            <li>Your information is kept private.</li>

                        </ul>




                        <label class="check">

                            <input type="checkbox" name="agree" value="1">

                            I have read and accept the pre-appointment terms

                        </label>


                        <div class="buttons">

                            <a href="{{ route('patient.dashboard') }}">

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

        <script src="{{ asset('js/form-autosave.js') }}"></script>
    </body>

    </html>
