<!DOCTYPE html>

<html>

<head>

    <title>Personal Information</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    <link rel="stylesheet" href="{{ asset('css/appointment-booking.css') }}">

</head>

<body>

    @php
        $registeredName = trim(auth()->user()->name ?? '');
        $nameParts = $registeredName === '' ? [] : preg_split('/\s+/', $registeredName);
        $firstName = $nameParts[0] ?? '';
        $lastName = count($nameParts) > 1 ? array_pop($nameParts) : '';
        $middleName = count($nameParts) > 1 ? implode(' ', array_slice($nameParts, 1)) : '';
        $savedPersonal = session('appointment.personal', []);
    @endphp

    <div class="wrapper">

        <header>

            <h2>HEALTHCLICK</h2>

        </header>



        <div class="content">



            <!-- LEFT -->

            <div class="sidebar">

                <h3>

                    Book Your Consultation

                </h3>


                <div class="step">

                    <span>1</span>

                    Pre-Appointment Terms

                </div>



                <div class="step active">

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

                    Personal Information

                </h1>

                <p>Your registered name and email have been filled in from your signed-in HealthClick account.</p>

                @if ($errors->any())
                    <div class="form-errors">
                        <p>Please check the information below and try again.</p>

                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('appointments.step2.store') }}" data-autosave="appointment-step2">


                    @csrf



                    <label>

                        First Name

                    </label>

                    <input type="text" name="first_name"
                        value="{{ old('first_name', $savedPersonal['first_name'] ?? $firstName) }}"
                        autocomplete="given-name" class="@error('first_name') is-invalid @enderror" required>





                    <label>

                        Middle Name

                    </label>

                    <input type="text" name="middle_name"
                        value="{{ old('middle_name', $savedPersonal['middle_name'] ?? $middleName) }}"
                        autocomplete="additional-name" class="@error('middle_name') is-invalid @enderror">



                    <label>

                        Last Name

                    </label>

                    <input type="text" name="last_name"
                        value="{{ old('last_name', $savedPersonal['last_name'] ?? $lastName) }}"
                        autocomplete="family-name" class="@error('last_name') is-invalid @enderror" required>






                    <label>

                        Phone Number

                    </label>

                    <input type="tel" name="phone" inputmode="numeric" autocomplete="tel" pattern="09[0-9]{9}"
                        title="Enter an 11-digit Philippine mobile number beginning with 09"
                        class="@error('phone') is-invalid @enderror"
                        value="{{ old('phone', $savedPersonal['phone'] ?? '') }}" placeholder="09123456789"
                        maxlength="11" required>






                    <label>

                        Email Address

                    </label>

                    <input type="email" name="email"
                        value="{{ old('email', $savedPersonal['email'] ?? auth()->user()->email) }}"
                        autocomplete="email" class="@error('email') is-invalid @enderror" required>






                    <label>

                        Remarks

                    </label>

                    <textarea name="remarks" class="@error('remarks') is-invalid @enderror" rows="4">{{ old('remarks', $savedPersonal['remarks'] ?? '') }}</textarea>





                    <div class="buttons">


                        <a href="{{ route('appointments.step1') }}">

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
